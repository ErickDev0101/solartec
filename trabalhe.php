<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Trabalhe Conosco | Solartec</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --azul: #1e3a8a;
            --amarelo: #ffbc0d;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .card-form {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .btn-enviar {
            background-color: var(--amarelo);
            color: #000;
            font-weight: bold;
            border: none;
            padding: 12px;
        }

        .btn-enviar:hover {
            background-color: #e5a900;
        }

        .titulo {
            color: var(--azul);
            font-weight: bold;
            border-left: 5px solid var(--amarelo);
            padding-left: 15px;
        }
    </style>
</head>

<body>
    <div class="container mt-5 pt-4 text-center">
        <img src="assets/img/teclogo.png" alt="Trabalhe na SolarTec" height="150" class="mb-4 img-fluid">

        <h1 class="fw-bold text-primary">Faça parte da nossa <span style="color: var(--accent)">equipe</span>!</h1>
        <p class="text-muted lead mb-5">Preencha os dados abaixo e entraremos em contato.</p>
    </div>
    <div class="container mt-3">
        <a href="cliente/dashboard.php" class="text-decoration-none fw-bold" style="color: #1e3a8a;">
            <i class="fa fa-arrow-left me-2"></i> Voltar para o Dashboard
        </a>
    </div>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card card-form p-4 p-md-5">
                    <h2 class="titulo mb-4">Trabalhe com a Solartec</h2>

                    <form action="processa_trabalhe.php" method="POST" enctype="multipart/form-data">

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Nome Completo</label>
                                <input type="text" name="nome_completo" class="form-control"
                                    placeholder="Seu nome completo" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">CEP</label>
                                <input type="text" id="cep" name="cep" class="form-control" placeholder="00000-000"
                                    maxlength="9" onblur="buscaCEP(this.value)" onkeyup="handleZipCode(event)" required>
                            </div>

                            <div class="col-md-7">
                                <label class="form-label fw-bold">Cidade/Estado (Automático)</label>
                                <input type="text" id="cidade_estado" name="cidade_estado" class="form-control" readonly
                                    placeholder="Preenchido pelo CEP">
                            </div>

                            <div class="col-md-5">
                                <label class="form-label fw-bold">Telefone (WhatsApp)</label>
                                <input type="text" name="telefone" class="form-control" placeholder="(00) 00000-0000"
                                    maxlength="15" onkeyup="handlePhone(event)" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">E-mail</label>
                                <input type="email" name="email" class="form-control" placeholder="exemplo@gmail.com"
                                    required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Especialidade e Cursos</label>
                                <textarea name="especialidade" class="form-control" rows="3"
                                    placeholder="Ex: Engenheiro Elétrico, NR10, Instalação de Painéis..."
                                    required></textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Currículo (PDF)</label>
                                <input type="file" name="curriculo" class="form-control" accept="application/pdf"
                                    required>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-enviar w-100 text-uppercase">Enviar
                                    Candidatura</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Máscara de Telefone
        function handlePhone(event) {
            let input = event.target;
            input.value = phoneMask(input.value);
        }
        function phoneMask(value) {
            if (!value) return "";
            value = value.replace(/\D/g, '');
            value = value.replace(/(\d{2})(\d)/, "($1) $2");
            value = value.replace(/(\d{5})(\d)/, "$1-$2");
            return value;
        }

        // Máscara de CEP
        function handleZipCode(event) {
            let input = event.target;
            input.value = zipCodeMask(input.value);
        }
        function zipCodeMask(value) {
            if (!value) return "";
            value = value.replace(/\D/g, '');
            value = value.replace(/(\d{5})(\d)/, "$1-$2");
            return value;
        }

        // Busca de CEP Automática (ViaCEP)
        function buscaCEP(valor) {
            var cep = valor.replace(/\D/g, '');
            if (cep != "") {
                var validacep = /^[0-9]{8}$/;
                if (validacep.test(cep)) {
                    document.getElementById('cidade_estado').value = "Buscando...";
                    fetch(`https://viacep.com.br/ws/${cep}/json/`)
                        .then(res => res.json())
                        .then(dados => {
                            if (!("erro" in dados)) {
                                document.getElementById('cidade_estado').value = dados.localidade + " / " + dados.uf;
                            } else {
                                alert("CEP não encontrado.");
                                document.getElementById('cidade_estado').value = "";
                            }
                        });
                }
            }
        }
    </script>

</body>

</html>