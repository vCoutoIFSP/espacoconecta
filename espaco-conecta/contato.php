<?php
// Configurações do Banco de Dados (Credenciais da Hospedagem / phpMyAdmin)
$host = "localhost";
$usuario = "simplifica";
$senha = "extensao@2024";
$banco = "simplifica_espacoconecta";

// E-mail do Scrum Master (Victor Couto)
$email_scrum_master = "victor.couto@aluno.ifsp.edu.br";

$mensagem_status = "";
$tipo_alerta = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome     = trim(filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS));
    $email    = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $assunto  = trim(filter_input(INPUT_POST, 'assunto', FILTER_SANITIZE_SPECIAL_CHARS));
    $conteudo = trim(filter_input(INPUT_POST, 'conteudo', FILTER_SANITIZE_SPECIAL_CHARS));

    if (!empty($nome) && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($assunto) && !empty($conteudo)) {

        // 1. Salvar no Banco de Dados MySQL
        $salvo_bd = false;
        try {
            $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8mb4", $usuario, $senha, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
            $stmt = $pdo->prepare("INSERT INTO mensagens_contato (nome, email, assunto, conteudo) VALUES (:nome, :email, :assunto, :conteudo)");
            $stmt->execute([
                ':nome'     => $nome,
                ':email'    => $email,
                ':assunto'  => $assunto,
                ':conteudo' => $conteudo
            ]);
            $salvo_bd = true;
        } catch (PDOException $e) {
            // Caso o banco ainda não esteja configurado, segue para o envio de e-mail
            $salvo_bd = false;
        }

        // 2. Enviar E-mail para o Scrum Master
        $titulo_email = "[Espaço Conecta] Novo Contato: " . $assunto;
        $corpo_email  = "Você recebeu uma nova mensagem pelo portal Espaço Conecta.\n\n";
        $corpo_email .= "Nome: " . $nome . "\n";
        $corpo_email .= "E-mail: " . $email . "\n";
        $corpo_email .= "Assunto: " . $assunto . "\n\n";
        $corpo_email .= "Conteúdo:\n" . $conteudo . "\n";

        $headers  = "From: nao-responda@" . $_SERVER['HTTP_HOST'] . "\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        $enviado_email = @mail($email_scrum_master, $titulo_email, $corpo_email, $headers);

        if ($salvo_bd || $enviado_email) {
            $mensagem_status = "Mensagem enviada com sucesso! Nosso Scrum Master entrará em contato em breve.";
            $tipo_alerta = "alerta-sucesso";
        } else {
            $mensagem_status = "Erro ao processar o envio. Verifique as credenciais do banco/servidor.";
            $tipo_alerta = "alerta-erro";
        }
    } else {
        $mensagem_status = "Por favor, preencha todos os campos corretamente.";
        $tipo_alerta = "alerta-erro";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Entre em contato com o Espaço Conecta para solicitar ações de extensão, consultoria ou parcerias.">
  <title>Contatos e Fale Conosco | Espaço Conecta</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <nav class="navbar" aria-label="Navegação Principal">
      <a href="index.html" class="brand">
        <img src="https://iili.io/nP1xgqB.png" alt="Logo Espaço Conecta">
        <span class="brand-text">
          <span class="brand-name">Espaço Conecta</span>
          <span class="brand-sub">IFSP Campus Guarulhos</span>
        </span>
      </a>

      <button class="menu-toggle" type="button" aria-label="Abrir menu de navegação" aria-expanded="false">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>

      <ul class="nav-links">
        <li><a href="index.html">Início</a></li>
        <li><a href="quem-somos.html">Quem Somos</a></li>
        <li><a href="personas.html">Personas</a></li>
        <li><a href="index.html#analise-swot">Análise SWOT</a></li>
        <li><a href="contato.php" class="nav-cta ativo">Fale Conosco</a></li>
      </ul>
    </nav>
  </header>

  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Canal Direto</span>
      <h1>Contatos e Fale Conosco</h1>
      <p>Solicite ações de extensão, proponha parcerias com sua ONG ou tire dúvidas diretamente com nossa equipe no IFSP Campus Guarulhos.</p>
    </div>
  </section>

  <main>
    <section>
      <div class="container contato-grid">
        <aside class="contato-info-card">
          <h2>Vamos conectar sua causa à tecnologia</h2>
          <p>Sua mensagem é registrada no banco de dados do projeto e encaminhada diretamente ao nosso Scrum Master para triagem ágil.</p>
          <ul class="contato-canais">
            <li>
              <strong>Scrum Master Responsável</strong>
              Victor Paulo Couto dos Santos
            </li>
            <li>
              <strong>Núcleo Institucional</strong>
              Desenvolvimento e Segurança de Sistemas para Internet — IFSP Campus Guarulhos
            </li>
            <li>
              <strong>Endereço</strong>
              Av. Salgado Filho, 3501 — Centro, Guarulhos - SP, CEP 07115-000
            </li>
            <li>
              <strong>Atendimento</strong>
              Segunda a Sexta, horário acadêmico
            </li>
          </ul>
        </aside>

        <div class="form-card">
          <?php if (!empty($mensagem_status)): ?>
            <div class="alerta <?php echo $tipo_alerta; ?>" role="status">
              <?php echo $mensagem_status; ?>
            </div>
          <?php endif; ?>

          <form action="contato.php" method="POST" id="formContato">
            <div class="form-group">
              <label for="nome">Nome Completo *</label>
              <input type="text" id="nome" name="nome" required placeholder="Digite seu nome ou o nome da ONG">
            </div>

            <div class="form-group">
              <label for="email">E-mail *</label>
              <input type="email" id="email" name="email" required placeholder="seuemail@exemplo.com.br">
            </div>

            <div class="form-group">
              <label for="assunto">Assunto *</label>
              <input type="text" id="assunto" name="assunto" required placeholder="Ex: Solicitação de Consultoria / Parceria">
            </div>

            <div class="form-group">
              <label for="conteudo">Conteúdo *</label>
              <textarea id="conteudo" name="conteudo" rows="6" required placeholder="Descreva sua demanda, projeto social ou dúvida..."></textarea>
              <small class="char-hint" id="charHint">Mínimo de 10 caracteres.</small>
            </div>

            <button type="submit" class="btn" style="width: 100%; font-size: 1rem;">Enviar Mensagem ao Scrum Master</button>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand">Espaço Conecta</div>
          <p>Startup acadêmica dedicada à tecnologia social, segurança da informação e mobilização voluntária no IFSP Campus Guarulhos.</p>
        </div>
        <div class="footer-col">
          <h4>Navegação</h4>
          <ul class="footer-links">
            <li><a href="index.html">Início</a></li>
            <li><a href="quem-somos.html">Quem Somos</a></li>
            <li><a href="personas.html">Personas</a></li>
            <li><a href="index.html#analise-swot">Análise SWOT</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Extensão &amp; Contato</h4>
          <ul class="footer-links">
            <li><a href="quem-somos.html#consultoria">Consultoria &amp; LGPD</a></li>
            <li><a href="quem-somos.html#capacitacao">Capacitação Digital</a></li>
            <li><a href="quem-somos.html#projetos-engenharia">Projetos de Engenharia</a></li>
            <li><a href="contato.php">Fale Conosco</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        &copy; 2026 Espaço Conecta — Startup Acadêmica do IFSP Campus Guarulhos. Todos os direitos reservados.
      </div>
    </div>
  </footer>

  <script src="script.js"></script>
  <script>
    const formContato = document.getElementById('formContato');
    const campoConteudo = document.getElementById('conteudo');
    const charHint = document.getElementById('charHint');

    if (campoConteudo && charHint) {
      campoConteudo.addEventListener('input', () => {
        const len = campoConteudo.value.trim().length;
        charHint.textContent = len < 10
          ? `Faltam ${10 - len} caracteres para o mínimo recomendado.`
          : `${len} caracteres preenchidos.`;
      });
    }

    if (formContato && campoConteudo) {
      formContato.addEventListener('submit', function(e) {
        if (campoConteudo.value.trim().length < 10) {
          alert('Por favor, detalhe um pouco mais o conteúdo da sua mensagem (mínimo de 10 caracteres).');
          e.preventDefault();
        }
      });
    }
  </script>

</body>
</html>
