<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])) {
    header('Location: ?p=carrinho');
    exit;
}
?>
<nav aria-label="breadcrumb" class="bg-light py-3">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Início</a></li>
            <li class="breadcrumb-item"><a href="?p=carrinho">Carrinho</a></li>
            <li class="breadcrumb-item active">Finalizar Compra</li>
        </ol>
    </div>
</nav>

<section class="py-5">
    <div class="container">
        <h1 class="mb-4">Finalizar Compra</h1>

        <div class="row">
            <div class="col-lg-8">
                <form id="checkout-form" method="POST" action="services/checkout/create_order.php">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-person"></i> Dados Pessoais</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nome" class="form-label">Nome Completo *</label>
                                    <input type="text" class="form-control" id="nome" name="nome" required
                                        value="<?php echo isset($_SESSION['user_nome']) ? htmlspecialchars($_SESSION['user_nome']) : ''; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" required
                                        value="<?php echo isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : ''; ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="data_nascimento" class="form-label">Data de Nascimento *</label>
                                    <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required
                                        value="<?php echo isset($_SESSION['user_data_nascimento']) ? htmlspecialchars($_SESSION['user_data_nascimento']) : ''; ?>">
                                    <div class="form-text">Deve ter 18 anos ou mais</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="telefone" class="form-label">Telefone *</label>
                                    <input type="tel" class="form-control" id="telefone" name="telefone" required
                                        value="<?php echo isset($_SESSION['user_telefone']) ? htmlspecialchars($_SESSION['user_telefone']) : ''; ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-house"></i> Morada de Envio</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="morada" class="form-label">Morada Completa *</label>
                                <textarea class="form-control" id="morada" name="morada" rows="3" required><?php echo isset($_SESSION['user_morada']) ? htmlspecialchars($_SESSION['user_morada']) : ''; ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="cidade" class="form-label">Cidade *</label>
                                    <input type="text" class="form-control" id="cidade" name="cidade"
                                        value="<?php echo isset($_SESSION['user_cidade']) ? htmlspecialchars($_SESSION['user_cidade']) : 'Faro'; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="codigo_postal" class="form-label">Código Postal *</label>
                                    <input type="text" class="form-control" id="codigo_postal" name="codigo_postal"
                                        value="<?php echo isset($_SESSION['user_codigo_postal']) ? htmlspecialchars($_SESSION['user_codigo_postal']) : ''; ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="observacoes" class="form-label">Observações (opcional)</label>
                                <textarea class="form-control" id="observacoes" name="observacoes" rows="2" placeholder="Instruções especiais para entrega..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-truck"></i> Método de Envio</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="metodo_envio" id="envio_ctt" value="ctt" checked>
                                <label class="form-check-label" for="envio_ctt">
                                    <strong>CTT Expresso</strong> - €2.50
                                    <br><small class="text-muted">Entrega em 2-3 dias úteis</small>
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="metodo_envio" id="envio_transportadora" value="transportadora">
                                <label class="form-check-label" for="envio_transportadora">
                                    <strong>Transportadora</strong> - €4.50
                                    <br><small class="text-muted">Entrega em 1-2 dias úteis</small>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="metodo_envio" id="recolha_loja" value="recolha">
                                <label class="form-check-label" for="recolha_loja">
                                    <strong>Recolha na Loja</strong> - Grátis
                                    <br><small class="text-muted">Rua da Ria Formosa, 123, Faro</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-credit-card"></i> Método de Pagamento</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="metodo_pagamento" id="pagamento_mbway" value="mbway" checked>
                                <label class="form-check-label" for="pagamento_mbway">
                                    <i class="bi bi-phone fs-4"></i> <strong>MB Way</strong>
                                    <div class="mt-2" id="mbway-details">
                                        <input type="tel" class="form-control" name="mbway_telefone" placeholder="Número de telemóvel" maxlength="9">
                                    </div>
                                </label>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="metodo_pagamento" id="pagamento_multibanco" value="multibanco">
                                <label class="form-check-label" for="pagamento_multibanco">
                                    <i class="bi bi-bank fs-4"></i> <strong>Multibanco</strong>
                                    <br><small class="text-muted">Receberá a referência por email</small>
                                </label>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="metodo_pagamento" id="pagamento_paypal" value="paypal">
                                <label class="form-check-label" for="pagamento_paypal">
                                    <i class="bi bi-paypal fs-4"></i> <strong>PayPal</strong>
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="metodo_pagamento" id="pagamento_transferencia" value="transferencia">
                                <label class="form-check-label" for="pagamento_transferencia">
                                    <i class="bi bi-arrow-left-right fs-4"></i> <strong>Transferência Bancária</strong>
                                    <br><small class="text-muted">IBAN: PT50 0000 0000 0000 0000 0000 0</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="accept-terms" required>
                                <label class="form-check-label" for="accept-terms">
                                    Concordo com os <a href="#" data-bs-toggle="modal" data-bs-target="#termosModal">Termos e Condições</a>
                                    e autorizo o tratamento dos meus dados pessoais de acordo com a
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#privacidadeModal">Política de Privacidade</a>.
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg" id="submit-order-btn">
                            <i class="bi bi-lock"></i> Finalizar Encomenda
                        </button>
                        <a href="?p=carrinho" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left"></i> Voltar ao Carrinho
                        </a>
                    </div>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm sticky-top" style="top: 20px;">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-receipt"></i> Resumo da Encomenda</h5>
                    </div>
                    <div class="card-body">
                        <div id="order-summary">
                            <div class="text-center py-3">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">A carregar...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="termosModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Termos e Condições</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6>1. Aceitação dos Termos</h6>
                <p>Ao utilizar este site, aceita estes termos e condições na íntegra.</p>

                <h6>2. Encomendas</h6>
                <p>Todas as encomendas estão sujeitas a disponibilidade de stock. Reservamo-nos o direito de recusar qualquer encomenda.</p>

                <h6>3. Preços e Pagamentos</h6>
                <p>Os preços incluem IVA à taxa legal em vigor. O pagamento deve ser efetuado no ato da encomenda.</p>

                <h6>4. Entregas</h6>
                <p>Os prazos de entrega são indicativos e não vinculativos. Não nos responsabilizamos por atrasos causados por terceiros.</p>

                <h6>5. Devoluções</h6>
                <p>Aceitamos devoluções no prazo de 14 dias após a receção, desde que os produtos estejam nas condições originais.</p>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="privacidadeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Política de Privacidade</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6>1. Dados Pessoais</h6>
                <p>Recolhemos apenas os dados necessários para processar a sua encomenda: nome, morada, email e telefone.</p>

                <h6>2. Utilização dos Dados</h6>
                <p>Os dados são utilizados exclusivamente para processamento da encomenda e comunicação relacionada com a mesma.</p>

                <h6>3. Segurança</h6>
                <p>Implementamos medidas de segurança para proteger os seus dados contra acesso não autorizado.</p>

                <h6>4. Retenção de Dados</h6>
                <p>Conservamos os dados pelo tempo necessário para cumprir obrigações legais e fiscais.</p>

                <h6>5. Os Seus Direitos</h6>
                <p>Tem direito a aceder, retificar e eliminar os seus dados pessoais. Contacte-nos para exercer estes direitos.</p>
            </div>
        </div>
    </div>
</div>

<script src="js/shop/checkout.js"></script>
<script>
    $(document).ready(function() {
        loadOrderSummary();
    });
</script>