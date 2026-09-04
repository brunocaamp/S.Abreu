<!DOCTYPE html>
<html lang="pt-BR">
<?php include 'includes/modules/head.php'; ?>

<body>
<div class="page-wrapper">
    <!-- Preloader -->
    <div class="preloader"></div>

    <?php include 'includes/modules/header.php'; ?>

    <!-- Start main-content -->
    <section class="page-title" style="background-image: url(images/background/page-title-bg.jpg);">
        <div class="auto-container">
            <div class="title-outer">
                <h1 class="title">Contato</h1>
                <ul class="page-breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <li>Fale Conosco</li>
                </ul>
            </div>
        </div>
    </section>
    <!-- end main-content -->

    <!-- Page Contact area start here -->
    <section class="contact-details pt-120 pb-120">
        <div class="container">
            <div class="row g-5">
                <div class="col-md-6 col-lg-4 wow fadeInLeft" data-wow-delay="00ms" data-wow-duration="1500ms">
                    <div class="contact-details-block">
                        <div class="inner-box text-center">
                            <div class="icon mb-3">
                                <i class="fa-light fa-location-dot" style="font-size: 3.5rem; color: var(--theme-color1);"></i>
                            </div>
                            <h4 class="title">Endereço</h4>
                            <p class="text mt-2">Rod. dos Metalúrgicos, 9595, Casa de Pedra, Volta Redonda - RJ <br>
							Cep 27.258-000 
							</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <div class="contact-details-block">
                        <div class="inner-box text-center">
                            <div class="icon mb-3">
                                <i class="fa-light fa-phone-flip" style="font-size: 3.5rem; color: var(--theme-color1);"></i>
                            </div>
                            <h4 class="title">WhatsApp</h4>
                            <p class="text mt-2"><a href="https://wa.me/5524974045981?text=Ol%C3%A1,%20venho%20do%20site.%20Gostaria%20de%20fazer%20uma%20cota%C3%A7%C3%A3o!">+55 (24) 97404-5981</a><br>Atendimento de Seg a Sex</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInLeft" data-wow-delay="400ms" data-wow-duration="1500ms">
                    <div class="contact-details-block">
                        <div class="inner-box text-center">
                            <div class="icon mb-3">
                                <i class="fa-light fa-envelope" style="font-size: 3.5rem; color: var(--theme-color1);"></i>
                            </div>
                            <h4 class="title">E-mail</h4>
                            <p class="text mt-2"><a href="mailto:contato@sabreu.com.br">contato@sabreu.com.br</a><br>Comercial e Operacional</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-100">
                <div class="row g-5">
                    <div class="col-lg-6 content-column">
                        <div class="inner-column">
                            <div class="sec-title mb-30">
                                <h6 class="sub-title wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">Fale Conosco</h6>
                                <h2 class="title wow splt-txt" data-splitting>Estamos prontos para atender você</h2>
                                <p class="text wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">Tem dúvidas, precisa de uma cotação ou quer saber mais sobre nossos serviços logísticos? Preencha o formulário e nossa equipe entrará em contato o mais rápido possível.</p>
                            </div>
                            <div class="google-map">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3674.205731671999!2d-43.1812896!3d-22.9066491!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjLCsDU0JzI0LjAiUyA0M8KwMTAnNTIuNiJX!5e0!3m2!1spt-BR!2sbr!4v1620000000000!5m2!1spt-BR!2sbr" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" style="width:100%; height: 400px; border-radius: 10px;"></iframe>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 content-column">
                        <div class="inner-column right-column" style="background: #f8f9fa; padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                            <div class="sec-title mb-30">
                                <h2 class="title wow splt-txt" style="font-size: 32px;" data-splitting>Envie uma Mensagem</h2>
                                <p class="text wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">Todos os campos marcados com * são obrigatórios.</p>
                            </div>
                            <form id="contact_form" name="contact_form" action="includes/enviar-contato.php" method="post">
                                <input type="hidden" name="tipo" value="contato">
                                <div class="type-feild mb-3 position-relative">
                                    <i class="fa-light fa-user position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                                    <input name="nome" class="form-control required ps-5 py-3" style="border-radius: 8px; border: 1px solid #dee2e6;" type="text" placeholder="Seu Nome*" required>
                                </div>
                                <div class="type-feild mb-3 position-relative">
                                    <i class="fa-light fa-building position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                                    <input name="empresa" class="form-control ps-5 py-3" style="border-radius: 8px; border: 1px solid #dee2e6;" type="text" placeholder="Sua Empresa">
                                </div>
                                <div class="type-feild mb-3 position-relative">
                                    <i class="fa-light fa-envelope position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                                    <input name="email" class="form-control required ps-5 py-3" style="border-radius: 8px; border: 1px solid #dee2e6;" type="email" placeholder="E-mail*" required>
                                </div>
                                <div class="type-feild mb-3 position-relative">
                                    <i class="fa-light fa-phone position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                                    <input name="telefone" class="form-control required ps-5 py-3" style="border-radius: 8px; border: 1px solid #dee2e6;" type="text" placeholder="Telefone*" required>
                                </div>
                                <div class="type-feild mb-4 position-relative">
                                    <i class="fa-light fa-pen-to-square position-absolute start-0 ms-3 mt-3 text-muted"></i>
                                    <textarea name="mensagem" class="form-control required ps-5 py-3" style="border-radius: 8px; border: 1px solid #dee2e6; height: 120px;" placeholder="Digite sua mensagem aqui..." required></textarea>
                                </div>
                                <button type="submit" class="btn-one-rounded w-100 py-3" style="border-radius: 8px;"><i class="fa-light fa-paper-plane me-2"></i> Enviar Mensagem</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Page Contact area end here -->

    <?php include 'includes/modules/footer.php'; ?>

</div><!-- End Page Wrapper -->

<?php include 'includes/modules/js.php'; ?>
</body>
</html>