<?php
// Página inicial: mostra as últimas publicações guardadas na base de dados.
require __DIR__ . '/../src/db.php';

$sql = "SELECT p.token, p.descricao, p.nota, p.criado_em,
               l.nome AS local, l.morada,
               u.nome AS autor,
               (SELECT f.ficheiro FROM fotografias f
                WHERE f.publicacao_id = p.id
                ORDER BY f.id LIMIT 1) AS foto
        FROM publicacoes p
        JOIN locais l ON l.id = p.local_id
        JOIN utilizadores u ON u.id = p.utilizador_id
        WHERE p.estado = 'visivel'
        ORDER BY p.criado_em DESC
        LIMIT 10";
$publicacoes = $pdo->query($sql)->fetchAll();
?>
<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boa Paragem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/estilo.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="index.php">📍 Boa Paragem</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="#feed">Últimas Experiências</a></li>
                    <!-- Ainda não implementados -->
                    <li class="nav-item"><a class="nav-link disabled" aria-disabled="true">Publicar</a></li>
                    <li class="nav-item"><a class="nav-link disabled" aria-disabled="true">Perfil</a></li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Pesquisa (em breve)" disabled>
                    <button class="btn btn-outline-success" type="button" disabled>Procurar</button>
                </form>
            </div>
        </div>
    </nav>

    <header class="banner text-center text-white py-5 mb-4 shadow-sm">
        <h1 class="display-5 fw-bold mb-1">Boa Paragem</h1>
        <p class="lead mb-0">Descobre. Vive. Partilha.</p>
    </header>

    <main class="container mb-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <section id="feed">
                    <h2 class="h4 fw-bold text-dark mb-3">Últimas Experiências</h2>

                    <?php if (count($publicacoes) === 0): ?>
                        <div class="alert alert-info">Ainda não há publicações.</div>
                    <?php endif; ?>

                    <?php foreach ($publicacoes as $p): ?>
                        <div class="card mb-4 border-0 shadow-sm rounded-3 overflow-hidden">
                            <?php if ($p['foto']): ?>
                                <img src="<?= htmlspecialchars($p['foto']) ?>" class="card-img-top" alt="Foto de <?= htmlspecialchars($p['local']) ?>">
                            <?php endif; ?>
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h3 class="h5 card-title mb-0 fw-bold"><?= htmlspecialchars($p['local']) ?></h3>
                                    <span class="badge bg-success fs-6">Nota: <?= (int) $p['nota'] ?> / 5</span>
                                </div>
                                <?php if ($p['morada']): ?>
                                    <p class="text-muted small mb-2"><?= htmlspecialchars($p['morada']) ?></p>
                                <?php endif; ?>
                                <p class="card-text text-secondary"><?= htmlspecialchars($p['descricao']) ?></p>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <small class="text-muted">
                                        por <?= htmlspecialchars($p['autor']) ?> · <?= date('d/m/Y', strtotime($p['criado_em'])) ?>
                                    </small>
                                    <!-- Link público ainda não implementado (RF05) -->
                                    <button class="btn btn-sm btn-outline-primary" disabled>Partilhar link</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </section>
            </div>

            <div class="col-lg-4">
                <div class="bg-white p-4 rounded-3 shadow-sm border">
                    <h3 class="h5 fw-bold text-dark mb-3">💡 Antes de publicar</h3>
                    <ul class="text-secondary ps-3 mb-0">
                        <li class="mb-2">Diz o que mais gostaste e o que mudarias.</li>
                        <li class="mb-2">Escreve apenas sobre experiências reais.</li>
                        <li>Respeita a privacidade de outras pessoas.</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <div class="container">
            <p class="mb-0 small">© 2026 Boa Paragem · Projeto PAP de Davi Silva</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
