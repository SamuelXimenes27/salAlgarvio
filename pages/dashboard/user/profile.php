<?php

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?p=login');
    exit;
}

?>

<div id="message-container"></div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Informações Pessoais</h5>
            </div>
            <div class="card-body">
                <form id="formPerfil" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nome" class="form-label fw-semibold">Nome Completo *</label>
                            <input type="text"
                                class="form-control"
                                id="nome"
                                name="nome"
                                value="<?php echo htmlspecialchars($_SESSION['user_nome'] ?? ''); ?>"
                                required>
                            <div class="form-text">Seu nome completo</div>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email *</label>
                            <input type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                value="<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>"
                                required>
                            <div class="form-text">Usado para contacto e recuperação</div>
                        </div>

                        <div class="col-md-6">
                            <label for="username" class="form-label fw-semibold">Nome de Utilizador *</label>
                            <div class="input-group">
                                <span class="input-group-text">@</span>
                                <input type="text"
                                    class="form-control"
                                    id="username"
                                    name="username"
                                    value="<?php echo htmlspecialchars($_SESSION['user_username'] ?? ''); ?>"
                                    disabled
                                    style="background-color: #f8f9fa;">
                            </div>
                            <div class="form-text">Não pode ser alterado</div>
                        </div>

                        <div class="col-md-6">
                            <label for="telefone" class="form-label fw-semibold">Telefone</label>
                            <input type="tel"
                                class="form-control"
                                id="telefone"
                                name="telefone"
                                value="<?php echo htmlspecialchars($_SESSION['user_telefone'] ?? ''); ?>"
                                placeholder="+351 912 345 678">
                            <div class="form-text">Para contacto sobre encomendas</div>
                        </div>

                        <div class="col-md-6">
                            <label for="data_nascimento" class="form-label fw-semibold">Data de Nascimento</label>
                            <input type="date"
                                class="form-control"
                                id="data_nascimento"
                                name="data_nascimento"
                                value="<?php echo htmlspecialchars($_SESSION['user_data_nascimento'] ?? ''); ?>"
                                max="<?php echo date('Y-m-d'); ?>">
                            <div class="form-text">Para verificação de idade</div>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Nova Senha (opcional)</label>
                            <input type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                minlength="6"
                                placeholder="Deixe em branco para manter a atual">
                            <div class="form-text">Mínimo 6 caracteres</div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="fw-semibold mb-3"><i class="bi bi-geo-alt me-2"></i>Morada de Envio Padrão</h6>

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="morada" class="form-label">Morada</label>
                            <input type="text"
                                class="form-control"
                                id="morada"
                                name="morada"
                                value="<?php echo htmlspecialchars($_SESSION['user_morada'] ?? ''); ?>"
                                placeholder="Rua, número, andar...">
                        </div>

                        <div class="col-md-4">
                            <label for="codigo_postal" class="form-label">Código Postal</label>
                            <input type="text"
                                class="form-control"
                                id="codigo_postal"
                                name="codigo_postal"
                                value="<?php echo htmlspecialchars($_SESSION['user_codigo_postal'] ?? ''); ?>"
                                placeholder="0000-000">
                        </div>

                        <div class="col-md-6">
                            <label for="cidade" class="form-label">Cidade</label>
                            <input type="text"
                                class="form-control"
                                id="cidade"
                                name="cidade"
                                value="<?php echo htmlspecialchars($_SESSION['user_cidade'] ?? ''); ?>"
                                placeholder="Ex: Faro">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary px-4" id="btnSalvarPerfil">
                            <i class="bi bi-check-circle me-2"></i>Guardar Alterações
                        </button>
                        <button type="reset" class="btn btn-outline-secondary ms-2">
                            <i class="bi bi-arrow-clockwise me-2"></i>Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body text-center">
                <div class="bg-primary rounded-circle p-3 d-inline-block mb-3">
                    <i class="bi bi-person-check text-white fs-2"></i>
                </div>
                <h5 class="card-title"><?php echo htmlspecialchars($_SESSION['user_nome']); ?></h5>
                <p class="text-muted mb-2">@<?php echo htmlspecialchars($_SESSION['user_username']); ?></p>
                <div class="badge bg-info text-white mb-3">
                    <?php echo ucfirst($_SESSION['user_tipo']); ?>
                </div>
                <div class="small text-muted">
                    <i class="bi bi-envelope me-1"></i>
                    <?php echo htmlspecialchars($_SESSION['user_email']); ?>
                </div>
            </div>
        </div>


    </div>
</div>

<script src="js/user/profile.js"></script>
