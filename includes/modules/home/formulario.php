<!-- Quote Form area start here -->
<section id="contacts" class="modern-quote-section pt-120 pb-120">
    <div class="container">
        <div class="row g-5">
            <!-- Left Info -->
            <div class="col-lg-5 content-column">
                <div class="sec-title mb-30">
                    <h6 class="sub-title wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                        Solicite sua cotação de frete</h6>
                    <h2 class="title wow splt-txt" data-splitting>Precisa transportar cargas secas com segurança e responsabilidade?</h2>
                    
                    <p class="text mt-20 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                        A S.ABREU está preparada para atender sua empresa com frota estruturada, monitoramento 24h e experiência em rotas entre o Sudeste e o Norte do Brasil.
                    </p>
                    <p class="text wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms" style="font-weight: 500; color: var(--theme-color1);">
                        Solicite uma cotação e fale com nossa equipe.
                    </p>
                </div>
                
                <div class="contact-info-cards mt-40 wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                    <div class="info-card d-flex align-items-center mb-30">
                        <div class="icon">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <div class="text">
                            <p>Atendimento via WhatsApp</p>
                            <a href="https://wa.me/5524974045981?text=Ol%C3%A1,%20venho%20do%20site.%20Gostaria%20de%20fazer%20uma%20cota%C3%A7%C3%A3o!" target="_blank">+55 24 97404-5981</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Form -->
            <div class="col-lg-7">
                <div class="modern-form-block wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <form action="includes/enviar-contato.php" method="post" class="modern-quote-form">
                        <input type="hidden" name="tipo" value="cotacao">
                        <div class="row g-4">
                            <!-- Nome e Empresa -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nome Completo *</label>
                                    <div class="input-wrapper">
                                        <i class="fa-regular fa-user"></i>
                                        <input type="text" name="nome" class="form-control" placeholder="Digite seu nome" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Empresa *</label>
                                    <div class="input-wrapper">
                                        <i class="fa-regular fa-building"></i>
                                        <input type="text" name="empresa" class="form-control" placeholder="Nome da empresa" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Telefone e Email -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Telefone / WhatsApp *</label>
                                    <div class="input-wrapper">
                                        <i class="fa-solid fa-phone"></i>
                                        <input type="tel" name="telefone" class="form-control" placeholder="(00) 00000-0000" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>E-mail Corporativo *</label>
                                    <div class="input-wrapper">
                                        <i class="fa-regular fa-envelope"></i>
                                        <input type="email" name="email" class="form-control" placeholder="seu@email.com" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Tipo de Carga e Data -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tipo de Carga *</label>
                                    <div class="input-wrapper">
                                        <i class="fa-solid fa-box"></i>
                                        <select class="form-control form-select" name="tipo_carga" required>
                                            <option value="" disabled selected>Selecione</option>
                                            <option value="Carga Seca (Caixas)">Carga Seca (Caixas)</option>
                                            <option value="Paletizada">Paletizada</option>
                                            <option value="Granel">Granel</option>
                                            <option value="Outro">Outro</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Data Prevista *</label>
                                    <div class="input-wrapper">
                                        <i class="fa-regular fa-calendar"></i>
                                        <input type="date" name="data_prevista" class="form-control" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Origem e Destino -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Origem (Cidade/UF) *</label>
                                    <div class="input-wrapper">
                                        <i class="fa-solid fa-map-location-dot"></i>
                                        <input type="text" name="origem" class="form-control" placeholder="Ex: São Paulo, SP" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Destino (Cidade/UF) *</label>
                                    <div class="input-wrapper">
                                        <i class="fa-solid fa-location-dot"></i>
                                        <input type="text" name="destino" class="form-control" placeholder="Ex: Manaus, AM" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Peso e Volume -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Peso Aproximado</label>
                                    <div class="input-wrapper">
                                        <i class="fa-solid fa-weight-hanging"></i>
                                        <input type="text" name="peso" class="form-control" placeholder="Ex: 5000 kg">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Volume Aproximado</label>
                                    <div class="input-wrapper">
                                        <i class="fa-solid fa-cube"></i>
                                        <input type="text" name="volume" class="form-control" placeholder="Ex: 20 m³">
                                    </div>
                                </div>
                            </div>

                            <!-- Observacoes -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Observações</label>
                                    <div class="input-wrapper align-items-start pt-3">
                                        <i class="fa-regular fa-comment-dots"></i>
                                        <textarea name="observacoes" class="form-control" rows="4" placeholder="Detalhes adicionais sobre sua carga..."></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Button -->
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-submit">
                                    Solicitar Cotação Agora <i class="fa-solid fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Quote Form area end here -->