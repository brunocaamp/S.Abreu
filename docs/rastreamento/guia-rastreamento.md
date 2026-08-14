# Guia de Implementação de Rastreamento — S.ABREU Transportes

> Meta Pixel + Conversions API (CAPI), Google Tag Manager (GTM) e Google Analytics 4 (GA4)
> para mensurar campanhas de mídia paga (Meta Ads / Google Ads) no site institucional/lead-gen.
>
> **Objetivo do negócio:** medir com precisão os leads (cotação de frete e contato) e cliques de
> WhatsApp gerados pelas campanhas, para otimizar anúncios e calcular ROI/CPL corretamente.

---

## Índice

0. [Visão geral e arquitetura recomendada](#0-visão-geral-e-arquitetura-recomendada)
1. [Conceitos essenciais (didático)](#1-conceitos-essenciais-didático)
2. [Fase 0 — Contas e pré-requisitos](#2-fase-0--contas-e-pré-requisitos)
3. [Fase 1 — Instalar o GTM (o "hub")](#3-fase-1--instalar-o-gtm-o-hub)
4. [Fase 2 — GA4 via GTM](#4-fase-2--ga4-via-gtm)
5. [Fase 3 — Meta Pixel base (navegador)](#5-fase-3--meta-pixel-base-navegador)
6. [Fase 4 — Camada de dados e eventos de conversão (código do site)](#6-fase-4--camada-de-dados-e-eventos-de-conversão-código-do-site)
7. [Fase 5 — Conversions API no servidor (PHP)](#7-fase-5--conversions-api-no-servidor-php)
8. [Fase 6 — Consent Mode v2 e LGPD](#8-fase-6--consent-mode-v2-e-lgpd)
9. [Fase 7 — QA, validação e deduplicação](#9-fase-7--qa-validação-e-deduplicação)
10. [Manutenção e checklist final](#10-manutenção-e-checklist-final)
11. [Anexos — código pronto](#11-anexos--código-pronto)

---

## 0. Visão geral e arquitetura recomendada

### Fluxo de dados escolhido

```
                          ┌─────────────────────────────┐
   Navegador do visitante │  Site S.ABREU (PHP/XAMPP)   │
                          └──────────────┬──────────────┘
                                         │
                    dataLayer.push(...)  │  (evento de negócio + event_id)
                                         ▼
                          ┌─────────────────────────────┐
                          │  Google Tag Manager (web)   │  ← 1 hub, gerencia todas as tags
                          └───────┬──────────────┬──────┘
                                  │              │
                 (navegador)      │              │  (navegador)
                                  ▼              ▼
                    ┌───────────────────┐  ┌───────────────────┐
                    │  GA4              │  │  Meta Pixel        │
                    │  (Google tag)     │  │  (fbq browser)     │
                    └───────────────────┘  └─────────┬─────────┘
                                                     │  mesmo event_id
   ────────────────────────────────────────────────┼──────────────  DEDUPLICAÇÃO
                                                     │
   includes/enviar-contato.php  (servidor PHP)       ▼
                    ┌───────────────────────────────────────────┐
                    │  Meta Conversions API (CAPI) — evento Lead │  ← direto do PHP, via cURL
                    └───────────────────────────────────────────┘
```

### Decisão de arquitetura (e o porquê)

Para um site **PHP customizado de geração de leads** (não e-commerce), a combinação mais
**eficiente em custo e qualidade** é:

| Camada | Ferramenta | Como |
|---|---|---|
| Gerenciador de tags | **GTM (contêiner web)** | Um único hub. Nada de tag "solta" no código. |
| Analytics | **GA4 via GTM** | Google tag + eventos de conversão (`generate_lead`). |
| Pixel Meta (navegador) | **Meta Pixel via GTM** | `PageView`, `Lead`, `Contact`. |
| CAPI (servidor) | **Integração direta em PHP** | `Lead` no `enviar-contato.php` e `Contact` (WhatsApp) via beacon no `wa-track.php`, ambos deduplicados com o Pixel via `event_id`. |
| Privacidade | **Consent Mode v2 + banner LGPD** | Sinais de consentimento para Google e Meta. |

**Por que CAPI direto no PHP e NÃO o GTM Server-Side (sGTM) agora?**

- O evento que mais importa (o **Lead**) já acontece no servidor, dentro do
  `includes/enviar-contato.php`. Disparar a CAPI ali é trivial, **gratuito** e já entrega a
  resiliência server-side (contra bloqueadores de anúncio, iOS/ITP, falhas de rede) para a
  conversão que paga a conta.
- O sGTM (via Google Cloud ou stape.io) custa **~US$ 20+/mês** e adiciona bastante complexidade
  (contêiner servidor, subdomínio, DNS). Seus grandes ganhos aparecem em **e-commerce de alto
  tráfego**. Para lead-gen, a CAPI direta no Lead + Pixel no navegador captura ~95% do valor com
  ~5% do esforço.
- **Quando migrar para sGTM no futuro:** se o volume crescer muito, se você quiser rotear GA4 e
  Google Ads também pelo servidor, ou precisar estender a vida dos cookies (`_fbp`/`_ga`) para
  melhorar atribuição. Fica como evolução, não como pré-requisito.

> **Regra de ouro:** o mesmo `event_id` viaja pelo navegador (Pixel) **e** pelo servidor (CAPI).
> É isso que evita o Meta contar o mesmo lead duas vezes.

---

## 1. Conceitos essenciais (didático)

Leia esta seção uma vez; ela faz o resto do guia fazer sentido.

- **Meta Pixel / "Dataset":** trecho de JavaScript que envia eventos do **navegador** para o Meta
  (Facebook/Instagram Ads). O Meta vem renomeando "Pixel" para **"conjunto de dados" (dataset)**
  na interface — o **ID é o mesmo número**; integrações antigas continuam funcionando.

- **Conversions API (CAPI):** canal **servidor → Meta**. Envia o mesmo evento direto do seu backend
  (PHP), sem depender do navegador. Mais confiável porque não é afetado por bloqueadores de
  anúncio, Safari/ITP, nem falhas de carregamento de script.

- **Deduplicação (`event_id`):** quando você envia o **mesmo evento** pelo Pixel e pela CAPI, o Meta
  precisa saber que é **uma conversão só**. Ele deduplica quando os dois têm **o mesmo
  `event_name`** (ex.: `Lead`) **e o mesmo `event_id`**. Geramos o `event_id` **uma vez** (no
  navegador, no momento do envio do formulário) e o repassamos ao servidor.

- **Advanced Matching / EMQ (Event Match Quality):** quanto mais dados do usuário (e-mail, telefone,
  IP, user-agent, cookies `_fbp`/`_fbc`) você enviar, melhor o Meta casa o evento com uma pessoa e
  com o clique no anúncio. Dados pessoais (e-mail, telefone, nome) são **sempre enviados com hash
  SHA-256**; `fbp`/`fbc`/IP/user-agent vão em **texto puro**.
  - `_fbp`: cookie de primeira parte que identifica o navegador.
  - `_fbc`: derivado do parâmetro `fbclid` que o Meta adiciona à URL quando o usuário chega de um anúncio.

- **GTM (Google Tag Manager):** "controle remoto" de tags. Em vez de espalhar scripts pelo código,
  você instala **um** contêiner e gerencia GA4, Pixel etc. por uma interface, com **Preview** e
  versionamento. Componentes: **Tags** (o que dispara), **Triggers/Acionadores** (quando dispara) e
  **Variables/Variáveis** (dados dinâmicos).

- **dataLayer:** uma fila JavaScript (`window.dataLayer`) onde o site "avisa" o GTM que algo
  aconteceu — ex.: `dataLayer.push({ event: 'lead_enviado', ... })`. É a **ponte** entre o seu
  código e o GTM.

- **GA4 (Google Analytics 4):** a analytics atual do Google (sucessora do Universal Analytics, que
  foi desativado em jul/2023). Modelo baseado em **eventos**. Marca-se um evento como **"Evento
  principal" (Key Event)** para tratá-lo como conversão.

- **Consent Mode v2:** forma padronizada de comunicar consentimento ao Google. Quatro sinais:
  `analytics_storage`, `ad_storage`, `ad_user_data`, `ad_personalization`. Com ele, mesmo sem
  consentimento o Google pode fazer **modelagem de conversões** (pings sem cookies).

---

## 2. Fase 0 — Contas e pré-requisitos

> Se você já tem alguma dessas contas, apenas anote os IDs e **pule** o passo.

**2.1. Conta Google + GA4**
1. Acesse [analytics.google.com](https://analytics.google.com) → **Administrador** → **Criar
   propriedade**. Nome: `S.ABREU`, fuso `(GMT-03:00) Brasília`, moeda `BRL`.
2. Crie um **fluxo de dados** do tipo **Web** com a URL do site.
3. Anote o **ID de métricas** no formato `G-XXXXXXXXXX`.

**2.2. Google Tag Manager**
1. Acesse [tagmanager.google.com](https://tagmanager.google.com) → **Criar conta**.
2. Contêiner: nome = domínio do site, plataforma = **Web**.
3. Anote o **ID do contêiner** no formato `GTM-XXXXXXX`.

**2.3. Meta Business + Pixel/Dataset + Token da CAPI**
1. Acesse [business.facebook.com](https://business.facebook.com) e crie/entre no **Gerenciador de
   Negócios**.
2. Vá em **Gerenciador de Eventos** (Events Manager) → **Conectar fontes de dados** → **Web** →
   crie o **Pixel/Dataset**. Anote o **ID do dataset** (numérico, ex.: `123456789012345`).
3. **Verifique o domínio** em **Configurações do Negócio → Segurança da marca → Domínios**
   (importante para atribuição e priorização de eventos).
4. Gere o **token de acesso da CAPI**: no Gerenciador de Eventos → seu dataset → aba
   **Configurações** → seção **Conversions API** → **Gerar token de acesso**. **Guarde com
   segurança** (é uma senha; nunca comite no Git).

**2.4. Checklist de IDs (preencha antes de continuar)**

| Item | Valor |
|---|---|
| GA4 – ID de métricas | `G-__________` |
| GTM – ID do contêiner | `GTM-_______` |
| Meta – ID do dataset/pixel | `_______________` |
| Meta – Token da CAPI | *(guardar fora do Git)* |
| Meta – Código de teste (test_event_code) | *(pega na hora do teste)* |

---

## 3. Fase 1 — Instalar o GTM (o "hub")

O GTM tem duas partes: um `<script>` no `<head>` e um `<noscript>` logo após o `<body>`.
No seu site, o `<head>` é compartilhado por **[includes/modules/head.php](../../includes/modules/head.php)**
(incluído em todas as páginas) e o `<body>` começa em cada página, com o
**[includes/modules/header.php](../../includes/modules/header.php)** logo no topo.

> ⚠️ Ordem importa: o **Consent Mode default** (Fase 6) precisa vir **antes** do script do GTM.
> Já vamos deixar o espaço reservado.

**3.1.** No topo do `<head>` em `includes/modules/head.php`, logo depois de `<meta charset="utf-8">`,
insira (troque `GTM-XXXXXXX`):

> ℹ️ Você optou por adicionar o **consentimento (LGPD) na fase final**. Por isso, **agora** entra
> apenas o GTM. O bloco de *Consent Mode default* (`denied`) será adicionado **acima deste script**
> na [Fase 6](#8-fase-6--consent-mode-v2-e-lgpd), junto do banner — assim os testes das Fases 2–7
> não ficam bloqueados por falta de consentimento.

```html
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-XXXXXXX');</script>
<!-- End Google Tag Manager -->
```

**3.2.** No topo de `includes/modules/header.php` (primeira linha do arquivo), insira o `noscript`
(troque `GTM-XXXXXXX`):

```html
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-XXXXXXX"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
```

**3.3.** Salve, abra o site e ative o **Preview** no GTM (botão *Prévia* → digite a URL local, ex.:
`http://localhost/S.Abreu/`). Deve aparecer "Tag Manager conectado". Se estiver testando em XAMPP
local, o Preview funciona com `localhost`.

---

## 4. Fase 2 — GA4 via GTM

**4.1. Variável de configuração**
- GTM → **Variáveis** → **Nova** → tipo **Google tag** *(ou use direto na tag abaixo)*.
- Guarde o `G-XXXXXXXXXX` numa **variável constante** chamada `CONST - GA4 ID` (facilita reuso).

**4.2. Tag base do GA4 (Google Tag)**
1. **Tags** → **Nova** → **Google tag**.
2. **ID da tag:** `{{CONST - GA4 ID}}`.
3. **Acionador:** **Initialization - All Pages** (recomendado para Consent Mode).
4. Nomeie `GA4 - Config` e salve.

**4.3. Evento de conversão de lead (`generate_lead`)** — criaremos o acionador na Fase 4; deixe a
tag pronta:
1. **Tags** → **Nova** → **Google Analytics: evento do GA4**.
2. **Measurement ID:** `{{CONST - GA4 ID}}`.
3. **Nome do evento:** `generate_lead`.
4. **Parâmetros do evento:**
   - `form_type` = `{{DLV - form_type}}` *(criaremos a variável na Fase 4)*
   - `value` = `{{DLV - value}}`
   - `currency` = `BRL`
5. **Acionador:** `CE - lead_enviado` *(criaremos na Fase 4)*.
6. Nomeie `GA4 - generate_lead`.

**4.4. Marcar como conversão no GA4**
- Em GA4 → **Administrador** → **Eventos principais** → **Novo evento principal** →
  digite `generate_lead`. (Também pode marcar `whatsapp_click` se quiser contá-lo como conversão.)

---

## 5. Fase 3 — Meta Pixel base (navegador)

Vamos usar **Tag de HTML personalizado** (confiável e independente de versão de template).

**5.1. Variável constante do Pixel**
- GTM → **Variáveis** → **Nova** → **Constante** → nome `CONST - Meta Pixel ID`, valor = seu ID do
  dataset.

**5.2. Tag base do Pixel (PageView)**
1. **Tags** → **Nova** → **HTML personalizado**.
2. Cole (o `{{CONST - Meta Pixel ID}}` é substituído pelo GTM):

```html
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '{{CONST - Meta Pixel ID}}');
fbq('track', 'PageView');
</script>
```
3. **Acionador:** **Initialization - All Pages**.
4. **Consentimento adicional** (aba *Configurações avançadas → Consentimento*): exigir
   `ad_storage`. Assim o Pixel só dispara com consentimento de marketing.
5. Nomeie `Meta - Base Pixel`.

**5.3. Tag do evento Lead (navegador)** — dispara com o mesmo `event_id` da CAPI:
1. **Tags** → **Nova** → **HTML personalizado**:

```html
<script>
  fbq('track', 'Lead', {
    content_name: {{DLV - form_type}},
    value: {{DLV - value}},
    currency: 'BRL'
  }, { eventID: {{DLV - event_id}} });
</script>
```
2. **Acionador:** `CE - lead_enviado` (Fase 4).
3. **Tag de sequência (opcional, recomendado):** em *Configurações avançadas → Ordem de disparo*,
   marque para disparar **depois** de `Meta - Base Pixel`, garantindo que `fbq` já exista.
4. Consentimento adicional: `ad_storage`.
5. Nomeie `Meta - Lead`.

**5.4. Tag do evento Contact (clique no WhatsApp):** — dispara com o mesmo `event_id` que o
servidor usa na CAPI (deduplicação), igual ao Lead.
```html
<script>
  fbq('track', 'Contact', {}, { eventID: {{DLV - event_id}} });
</script>
```
- **Acionador:** `CE - whatsapp_click` (Fase 4). Consentimento: `ad_storage`. Nome: `Meta - Contact`.

---

## 6. Fase 4 — Camada de dados e eventos de conversão (código do site)

Aqui conectamos o **código do site** ao GTM. Dois eventos de negócio:
**envio de formulário** (lead) e **clique no WhatsApp**.

### 6.1. Disparar o lead no `js/form-envio.js`

O arquivo **[js/form-envio.js](../../js/form-envio.js)** já centraliza os dois formulários e tem o
ponto exato de sucesso (`if (data.status)`). Faremos 3 mudanças:

1. Gerar um `event_id` no envio.
2. Enviar esse `event_id` (e a URL) ao servidor, junto do `FormData`.
3. No sucesso, empurrar o evento para o `dataLayer`.

**Adicione** um gerador de ID no topo do arquivo (dentro do IIFE):

```js
function gerarEventId() {
  if (window.crypto && crypto.randomUUID) return crypto.randomUUID();
  return 'ev-' + Date.now() + '-' + Math.random().toString(16).slice(2);
}
```

No handler de `submit`, **antes** do `fetch(...)`, logo após `var formData = new FormData(form);`:

```js
var eventId = gerarEventId();
formData.append('event_id', eventId);
formData.append('event_source_url', window.location.href);
```

E dentro do `.then(...)`, no bloco de sucesso (`if (data.status) { ... }`), **adicione**:

```js
var valorLead = (tipo === 'cotacao') ? 50 : 10; // valor estimado do lead (ajuste depois)
window.dataLayer = window.dataLayer || [];
window.dataLayer.push({
  event: 'lead_enviado',
  form_type: tipo,       // 'contato' ou 'cotacao'
  value: valorLead,
  currency: 'BRL',
  event_id: eventId      // MESMO id que o servidor usará (deduplicação)
});
```

> Note que **não** enviamos e-mail/telefone crus para o `dataLayer` — a qualidade de correspondência
> (EMQ) vem do lado servidor (CAPI), com hash. Isso mantém o navegador limpo de dados pessoais.
> O valor `50/10` é só um "peso" para otimização por valor; ajuste conforme seu ticket médio.

### 6.2. Variáveis no GTM

GTM → **Variáveis** → **Nova** → **Variável da camada de dados** (Data Layer Variable), uma para
cada, com o nome do dataLayer:

| Nome da variável no GTM | Nome da variável do dataLayer |
|---|---|
| `DLV - form_type` | `form_type` |
| `DLV - value` | `value` |
| `DLV - event_id` | `event_id` |

### 6.3. Acionador do lead

GTM → **Acionadores** → **Novo** → **Evento personalizado** → **Nome do evento:** `lead_enviado`
→ dispara em **Todos os eventos personalizados**. Nomeie `CE - lead_enviado`.
(É este acionador usado por `GA4 - generate_lead` e `Meta - Lead`.)

### 6.4. Clique no WhatsApp (navegador + servidor, deduplicado)

O site tem vários links `https://wa.me/5524974045981` (header, hero, contato, formulário). O clique
no WhatsApp **não passa pelo seu servidor** (é um link externo), então, para medi-lo pela CAPI,
usamos um `sendBeacon()` no clique. O arquivo **[js/wa-track.js](../../js/wa-track.js)** (já incluído
no [js.php](../../includes/modules/js.php)) faz duas coisas com o **mesmo `event_id`**:

- envia um beacon para **[includes/wa-track.php](../../includes/wa-track.php)**, que dispara a CAPI
  `Contact` no servidor (confiável mesmo se a página navegar);
- faz `dataLayer.push({ event: 'whatsapp_click', event_id, link_url })` para o GTM disparar o Pixel.

Por isso o gatilho do WhatsApp no GTM é um **evento personalizado**, não um "clique":

1. **Acionador** → **Novo** → **Evento personalizado** → **Nome do evento:** `whatsapp_click` →
   dispara em **Todos os eventos personalizados**. Nomeie `CE - whatsapp_click`.
2. Use-o na tag `Meta - Contact` (Fase 5.4, com `eventID`) para deduplicar com a CAPI.
3. Opcional: crie a tag **GA4 - whatsapp_click** (evento GA4 `whatsapp_click`) com o mesmo
   acionador; se quiser, adicione o parâmetro `link_url = {{DLV - link_url}}`.

> As variáveis de clique integradas (**Click URL** etc.) deixam de ser necessárias para o WhatsApp
> nesta abordagem — pode mantê-las ativadas, não atrapalham.

---

## 7. Fase 5 — Conversions API no servidor (PHP)

Enviaremos o evento **`Lead`** direto do PHP, com o **mesmo `event_id`** gerado no navegador
(deduplicação), dados pessoais com **hash SHA-256** e `_fbp`/`_fbc`/IP/user-agent em texto puro.

### 7.1. Criar `includes/meta-capi.php`

Crie o arquivo com o conteúdo do **[Anexo A](#anexo-a--includesmeta-capiphp)**. Ele expõe a função
`enviarMetaCAPI(...)` e centraliza credenciais e hashing.

> 🔒 **Segurança:** o token da CAPI é uma credencial. **Não comite** o valor real no Git. Opções:
> (a) colocar num arquivo `includes/meta-config.php` fora do versionamento (`.gitignore`), ou
> (b) usar variável de ambiente. O Anexo A já lê de um `meta-config.php` opcional.

### 7.2. Chamar a CAPI no `includes/enviar-contato.php`

No **[includes/enviar-contato.php](../../includes/enviar-contato.php)**, logo após o
`require_once __DIR__ . '/mailer/phpmailer.php';`, adicione:

```php
require_once __DIR__ . '/meta-capi.php';
```

E no bloco de sucesso, **dentro** de `if ($enviado) { ... }`, **antes** do `response(true, ...)`:

```php
$eventId   = filter_input(INPUT_POST, 'event_id', FILTER_SANITIZE_SPECIAL_CHARS)
             ?: bin2hex(random_bytes(8));
$sourceUrl = filter_input(INPUT_POST, 'event_source_url', FILTER_SANITIZE_URL) ?: '';
$telefone  = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS) ?: '';

enviarMetaCAPI('Lead', $eventId,
    ['email' => $email, 'phone' => $telefone, 'first_name' => $nome],
    ['form_type' => $tipo, 'content_name' => $assunto, 'value' => 1, 'currency' => 'BRL'],
    $sourceUrl
);
```

> Disparamos a CAPI **no mesmo ponto** em que o JS dispara o Pixel (sucesso do envio). Assim os dois
> eventos `Lead` chegam com o mesmo `event_id` e o Meta deduplica.

### 7.3. Pontos de atenção do servidor

- **`event_time`** deve estar em segundos (Unix) e dentro de 7 dias — a função usa `time()`. ✔
- **Fuso/relógio do servidor** correto (senão o evento pode ser rejeitado).
- **cURL** habilitado no PHP (extensão `php_curl` — no XAMPP costuma vir ativa).
- A chamada tem **timeout curto (5s)** e **nunca** deve quebrar o envio do e-mail se a API falhar.

---

## 8. Fase 6 — Consent Mode v2 e LGPD

O Brasil (LGPD) não exige opt-in prévio tão rígido quanto o GDPR europeu, mas **coletar
consentimento é boa prática** e as políticas de Google/Meta caminham para exigir sinais de
consentimento. Já deixamos o **default `denied`** na Fase 1; falta o banner que faz o **update**.

**8.1. Banner mínimo (LGPD)** — veja o **[Anexo B](#anexo-b--banner-de-consentimento-lgpd)**. Ele:
- mostra um aviso na primeira visita;
- ao **Aceitar**, chama `gtag('consent','update', { ...: 'granted' })`;
- guarda a escolha em `localStorage` para não repetir.

**8.2. Estratégia de consentimento**
- **Consent Mode Básico:** tags só disparam **após** consentimento (mais conservador).
- **Consent Mode Avançado (recomendado):** as tags do Google carregam já com o default `denied` e o
  Google faz **modelagem** de conversões mesmo sem consentimento (pings sem cookie). As tags do Meta
  ficam **bloqueadas por consentimento** (via *Consentimento adicional → ad_storage* no GTM).

**8.3. Onde o consentimento age**
- **GA4 / Google tag:** respeita `analytics_storage`/`ad_storage` **nativamente**.
- **Meta Pixel (HTML personalizado):** gate via **Consentimento adicional** na tag (Fases 5.2–5.4).
- **CAPI (servidor):** para leads enviados via formulário, o usuário forneceu os dados
  ativamente; ainda assim, respeite a escolha dele conforme sua política de privacidade.

---

## 9. Fase 7 — QA, validação e deduplicação

Valide **antes** de publicar o contêiner do GTM. Use o **Preview** do GTM em todas as checagens.

**9.1. GTM Preview (Tag Assistant)**
- Clique em *Prévia*, navegue no site, envie um formulário de teste.
- Confirme: `GA4 - Config` dispara em todas as páginas; ao enviar o form, disparam
  `GA4 - generate_lead` e `Meta - Lead`; ao clicar no WhatsApp, dispara `Meta - Contact`.

**9.2. GA4 DebugView**
- GA4 → **Administrador** → **DebugView**. Com o Preview do GTM ativo, veja `page_view`,
  `generate_lead` (com `form_type`/`value`) e `whatsapp_click` chegando em tempo real.

**9.3. Meta — Testar eventos (test_event_code)**
- Gerenciador de Eventos → seu dataset → aba **Testar eventos**. Copie o **código de teste**
  (`TESTxxxxx`) e coloque em `META_TEST_EVENT_CODE` no `meta-config.php` **temporariamente**.
- Envie um lead: você deve ver **dois** recebimentos do evento `Lead` — um do **Navegador** (Pixel)
  e um do **Servidor** (CAPI) — marcados como **"Deduplicados"** (mesmo `event_id`). ✔
- Instale a extensão **Meta Pixel Helper** (Chrome) para inspecionar o disparo no navegador.
- **Remova** o `test_event_code` depois dos testes.

**9.4. Deduplicação — critérios de sucesso**
- Mesmo `event_name` (`Lead`) e mesmo `event_id` nos dois canais.
- No painel, o evento aparece com origem "Navegador e Servidor" e sem contagem dobrada.

**9.5. Qualidade da correspondência (EMQ)**
- No dataset, veja a nota de **Qualidade da correspondência de eventos**. Quanto mais parâmetros
  (email, telefone, IP, user-agent, `_fbp`, `_fbc`), maior a nota. Meta > 6.0 é bom para lead-gen.

**9.6. Publicar**
- GTM → **Enviar** → nomeie a versão (ex.: `v1 – GA4 + Meta Pixel + CAPI`) → **Publicar**.

---

## 10. Manutenção e checklist final

**Checklist de go-live**

- [ ] GTM instalado no `head.php` + `noscript` no `header.php`.
- [ ] `GA4 - Config` disparando em todas as páginas (DebugView OK).
- [ ] `Meta - Base Pixel` (PageView) OK no Pixel Helper.
- [ ] `event_id` gerado no `form-envio.js`, enviado ao servidor e ao `dataLayer`.
- [ ] `Meta - Lead` (navegador) + CAPI `Lead` (servidor) **deduplicados**.
- [ ] `generate_lead` marcado como **Evento principal** no GA4.
- [ ] Clique de WhatsApp rastreado (`Contact` / `whatsapp_click`).
- [ ] Token da CAPI **fora do Git** (`meta-config.php` no `.gitignore`).
- [ ] `test_event_code` **removido** após os testes.
- [ ] Banner de consentimento ativo; tags respeitando consentimento.
- [ ] Contêiner do GTM **publicado**.

**Manutenção**
- Atualize a versão da Graph API (`META_API_VERSION`) ~1x por ano (o Meta aposenta versões em ciclo
  contínuo; a v25.0 saiu em fev/2026).
- Ao criar novos formulários/CTAs, reutilize o padrão `dataLayer.push({event:'lead_enviado', ...})`.
- Revise mensalmente a nota de EMQ e a taxa de deduplicação no Gerenciador de Eventos.

---

## 11. Anexos — código pronto

### Anexo A — `includes/meta-capi.php`

```php
<?php
/**
 * Integração Meta Conversions API (CAPI) — S.ABREU
 * Envia eventos server-side (ex.: Lead) deduplicados com o Pixel via event_id.
 *
 * Credenciais: crie includes/meta-config.php (NÃO versionar) definindo:
 *   define('META_DATASET_ID', '000000000000000');
 *   define('META_CAPI_TOKEN', 'EAAG...');
 *   define('META_TEST_EVENT_CODE', ''); // 'TESTxxxxx' só durante testes
 */

$__meta_cfg = __DIR__ . '/meta-config.php';
if (is_file($__meta_cfg)) require_once $__meta_cfg;

if (!defined('META_DATASET_ID'))     define('META_DATASET_ID', '');
if (!defined('META_CAPI_TOKEN'))     define('META_CAPI_TOKEN', '');
if (!defined('META_TEST_EVENT_CODE'))define('META_TEST_EVENT_CODE', '');
if (!defined('META_API_VERSION'))    define('META_API_VERSION', 'v25.0');

/** Normaliza (trim + minúsculas) e aplica SHA-256. Retorna null se vazio. */
function metaHash($valor) {
    $valor = trim(mb_strtolower((string)$valor));
    return $valor === '' ? null : hash('sha256', $valor);
}

/** Telefone: só dígitos, garante DDI do Brasil (55) e aplica SHA-256. */
function metaHashPhone($valor) {
    $d = preg_replace('/\D+/', '', (string)$valor);
    if ($d === '') return null;
    if (strlen($d) <= 11) $d = '55' . $d; // adiciona DDI se veio sem
    return hash('sha256', $d);
}

/** Melhor tentativa de IP real do cliente (respeitando proxies comuns). */
function metaClientIp() {
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) {
            $ip = trim(explode(',', $_SERVER[$k])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
        }
    }
    return null;
}

/**
 * Envia um evento para a CAPI. Nunca lança exceção para não quebrar o fluxo do site.
 *
 * @param string $eventName  Ex.: 'Lead'
 * @param string $eventId    MESMO id usado no Pixel (deduplicação)
 * @param array  $user       ['email'=>, 'phone'=>, 'first_name'=>, 'last_name'=>]
 * @param array  $custom      custom_data (ex.: ['form_type'=>'cotacao','value'=>1,'currency'=>'BRL'])
 * @param string $sourceUrl  URL onde o evento ocorreu
 * @return string|false      Resposta da API (para log) ou false
 */
function enviarMetaCAPI($eventName, $eventId, array $user = [], array $custom = [], $sourceUrl = '') {
    if (META_DATASET_ID === '' || META_CAPI_TOKEN === '') return false; // não configurado
    if (!function_exists('curl_init')) return false;                    // cURL indisponível

    $userData = array_filter([
        'em'                => !empty($user['email'])      ? [metaHash($user['email'])]        : null,
        'ph'                => !empty($user['phone'])      ? [metaHashPhone($user['phone'])]   : null,
        'fn'                => !empty($user['first_name']) ? [metaHash($user['first_name'])]   : null,
        'ln'                => !empty($user['last_name'])  ? [metaHash($user['last_name'])]    : null,
        'client_ip_address' => metaClientIp(),
        'client_user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        'fbp'               => $_COOKIE['_fbp'] ?? null,   // texto puro (não hashear)
        'fbc'               => $_COOKIE['_fbc'] ?? null,   // texto puro (não hashear)
    ], function ($v) { return $v !== null && $v !== [] && $v !== [null]; });

    $event = [
        'event_name'       => $eventName,
        'event_time'       => time(),
        'event_id'         => $eventId,
        'action_source'    => 'website',
        'event_source_url' => $sourceUrl,
        'user_data'        => $userData,
    ];
    if (!empty($custom)) $event['custom_data'] = $custom;

    $payload = ['data' => [$event]];
    if (META_TEST_EVENT_CODE !== '') $payload['test_event_code'] = META_TEST_EVENT_CODE;

    $url = 'https://graph.facebook.com/' . META_API_VERSION . '/'
         . META_DATASET_ID . '/events?access_token=' . urlencode(META_CAPI_TOKEN);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 5,
    ]);
    $resp = curl_exec($ch);
    $err  = curl_error($ch);
    curl_close($ch);

    // Log opcional para depuração (comente em produção se quiser):
    // @file_put_contents(__DIR__ . '/meta-capi.log',
    //     date('c') . " | " . ($err ?: $resp) . PHP_EOL, FILE_APPEND);

    return $err ? false : $resp;
}
```

### Anexo A.1 — `includes/meta-config.php` (NÃO versionar)

```php
<?php
// includes/meta-config.php  —  adicione ao .gitignore!
define('META_DATASET_ID', '000000000000000');       // seu ID do dataset/pixel
define('META_CAPI_TOKEN', 'COLE_SEU_TOKEN_AQUI');    // token da CAPI
define('META_TEST_EVENT_CODE', '');                  // 'TESTxxxxx' só durante testes
```

Adicione ao `.gitignore`:

```
includes/meta-config.php
includes/meta-capi.log
```

### Anexo B — Banner de consentimento (LGPD)

HTML/JS mínimo, sem dependências. Coloque num include (ex.: `includes/modules/consent.php`) e
inclua-o dentro do `<body>` (pode ser no fim do `header.php` ou no `footer.php`):

```html
<div id="lgpd-banner" style="display:none;position:fixed;left:0;right:0;bottom:0;z-index:9999;
     background:#102135;color:#fff;padding:16px 20px;font:14px/1.5 sans-serif;">
  <div style="max-width:1100px;margin:0 auto;display:flex;gap:16px;flex-wrap:wrap;align-items:center;justify-content:space-between;">
    <span>Usamos cookies para melhorar sua experiência e mensurar nossas campanhas. Ao continuar, você concorda com nossa política de privacidade.</span>
    <span style="display:flex;gap:8px;">
      <button id="lgpd-recusar" style="background:transparent;color:#fff;border:1px solid #fff;border-radius:6px;padding:8px 16px;cursor:pointer;">Recusar</button>
      <button id="lgpd-aceitar" style="background:var(--theme-color1,#009ea7);color:#fff;border:0;border-radius:6px;padding:8px 16px;cursor:pointer;">Aceitar</button>
    </span>
  </div>
</div>
<script>
(function () {
  function gtag(){ window.dataLayer = window.dataLayer || []; dataLayer.push(arguments); }
  var chave = 'sabreu_consent';
  var salvo = localStorage.getItem(chave);
  var banner = document.getElementById('lgpd-banner');

  function aplicar(estado) {
    gtag('consent', 'update', {
      'ad_storage':          estado,
      'ad_user_data':        estado,
      'ad_personalization':  estado,
      'analytics_storage':   estado
    });
  }
  if (salvo === 'granted') aplicar('granted');
  else if (salvo !== 'denied') banner.style.display = 'block';

  document.getElementById('lgpd-aceitar').onclick = function () {
    localStorage.setItem(chave, 'granted'); aplicar('granted'); banner.style.display = 'none';
  };
  document.getElementById('lgpd-recusar').onclick = function () {
    localStorage.setItem(chave, 'denied'); banner.style.display = 'none';
  };
})();
</script>
```

---

## Referências (verificadas — 2026)

- Meta — deduplicação Pixel + CAPI com `event_id`, dataset = mesmo ID do Pixel.
- Meta — Graph/Marketing API **v25.0** (lançada em 18/02/2026); versões rotacionam ~trimestralmente.
- Meta — dados pessoais com **SHA-256** (em, ph, fn, ln...); `fbp`/`fbc` em **texto puro**.
- Google — **Consent Mode v2** com `ad_user_data` e `ad_personalization`; GA4 respeita consentimento nativamente.
