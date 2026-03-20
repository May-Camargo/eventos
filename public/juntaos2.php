<?php
require_once "C:/Turma2/xampp/htdocs/evento/db/database.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/ParticipanteController.php";
require_once "C:/Turma2/xampp/htdocs/evento/Models/Participante.php";
require_once "C:/Turma2/xampp/htdocs/evento/Controllers/EventoController.php";
require_once "C:/Turma2/xampp/htdocs/evento/Models/Evento.php";

$participanteController = new ParticipanteController($pdo);
$participanteModel = new ParticipanteModel($pdo);

$eventoController = new EventoController($pdo);
$eventoModel = new EventoModel($pdo);

$erroAssociacao = '';

function contarInscricoesEvento(PDO $pdo, int $eventoId): int {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM participantesevento WHERE id_evento = ?");
    $stmt->execute([$eventoId]);
    return (int) $stmt->fetchColumn();
}

function obterLimiteEvento(PDO $pdo, int $eventoId): ?int {
    $stmt = $pdo->prepare("SELECT maxparticipantes FROM eventos WHERE id = ?");
    $stmt->execute([$eventoId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? (int) $row['maxparticipantes'] : null;
}

function existeInscricao(PDO $pdo, int $participanteId, int $eventoId, ?int $ignorarRegistroId = null): bool {
    $sql = "SELECT COUNT(*) FROM participantesevento WHERE id_part = ? AND id_evento = ?";
    $params = [$participanteId, $eventoId];
    if ($ignorarRegistroId !== null) {
        $sql .= " AND id_registro != ?";
        $params[] = $ignorarRegistroId;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn() > 0;
}

$participantes = $participanteModel->buscarTodos();
$eventos = $eventoModel->buscarTodos();
$eventosPorId = [];
foreach ($eventos as $evento) {
    $eventosPorId[$evento['id']] = $evento;
}

$action = $_POST['action'] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($action === 'cadastrar_juncao' && isset($_POST['participante'], $_POST['evento'])) {
            $participanteId = (int) $_POST['participante'];
            $eventoId = (int) $_POST['evento'];
            $nomeEvento = $eventosPorId[$eventoId]['nome'] ?? 'Desconhecido';
            $limite = obterLimiteEvento($pdo, $eventoId);
            if ($limite === null) {
                $erroAssociacao = 'Evento inválido.';
            } else {
                $inscritos = contarInscricoesEvento($pdo, $eventoId);
                if ($limite > 0 && $inscritos >= $limite) {
                    $erroAssociacao = sprintf('O evento "%s" já atingiu o limite de %d participantes.', $nomeEvento, $limite);
                } elseif (existeInscricao($pdo, $participanteId, $eventoId)) {
                    $erroAssociacao = sprintf('O participante já está inscrito no evento "%s".', $nomeEvento);
                } else {
                    $insert = $pdo->prepare("INSERT INTO participantesevento (id_part, id_evento) VALUES (?, ?)");
                    $insert->execute([$participanteId, $eventoId]);
                    header('Location: juntaos2.php');
                    exit;
                }
            }
        }

        if ($action === 'editar_juncao' && isset($_POST['id_registro'], $_POST['evento'], $_POST['participante'])) {
            $registroId = (int) $_POST['id_registro'];
            $eventoId = (int) $_POST['evento'];
            $participanteId = (int) $_POST['participante'];
            $statement = $pdo->prepare("SELECT id_evento FROM participantesevento WHERE id_registro = ?");
            $statement->execute([$registroId]);
            $registro = $statement->fetch(PDO::FETCH_ASSOC);
            if (!$registro) {
                $erroAssociacao = 'Junção não encontrada.';
            } else {
                $eventoAtual = (int) $registro['id_evento'];
                if ($eventoId !== $eventoAtual) {
                    $limite = obterLimiteEvento($pdo, $eventoId);
                    $nomeEvento = $eventosPorId[$eventoId]['nome'] ?? 'Desconhecido';
                    if ($limite === null) {
                        $erroAssociacao = 'Evento inválido.';
                    } else {
                        $inscritos = contarInscricoesEvento($pdo, $eventoId);
                        if ($limite > 0 && $inscritos >= $limite) {
                            $nomeEvento = $eventosPorId[$eventoId]['nome'] ?? 'Desconhecido';
                            $erroAssociacao = sprintf('O evento "%s" já atingiu o limite de %d participantes.', $nomeEvento, $limite);
                        } elseif (existeInscricao($pdo, $participanteId, $eventoId, $registroId)) {
                            $erroAssociacao = sprintf('O participante já está inscrito no evento "%s".', $nomeEvento);
                        } else {
                            $update = $pdo->prepare("UPDATE participantesevento SET id_evento = ? WHERE id_registro = ?");
                            $update->execute([$eventoId, $registroId]);
                            header('Location: juntaos2.php');
                            exit;
                        }
                    }
                } else {
                    $update = $pdo->prepare("UPDATE participantesevento SET id_evento = ? WHERE id_registro = ?");
                    $update->execute([$eventoId, $registroId]);
                    header('Location: juntaos2.php');
                    exit;
                }
            }
        }

        if ($action === 'deletar_juncao' && isset($_POST['id_registro'], $_POST['participante'])) {
            $registroId = (int) $_POST['id_registro'];
            $participanteId = (int) $_POST['participante'];
            $sql = "DELETE FROM participantesevento WHERE id_registro = ?";
            $params = [$registroId];
            if ($participanteId !== null) {
                $sql .= " AND id_part = ?";
                $params[] = $participanteId;
            }
            $delete = $pdo->prepare($sql);
            $delete->execute($params);
            header('Location: juntaos2.php');
            exit;
        }
    } catch (PDOException $e) {
        $erroAssociacao = 'Erro ao processar a junção: ' . $e->getMessage();
    }
}

$juncoes = [];
try {
    $query = "
        SELECT pe.id_registro, p.id AS participante_id, p.nome AS participante, e.id AS evento_id, e.nome AS evento
        FROM participantesevento pe
        JOIN participantes p ON p.id = pe.id_part
        JOIN eventos e ON e.id = pe.id_evento
        ORDER BY p.nome, e.nome
    ";
    $stmt = $pdo->query($query);
    $juncoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $erroAssociacao = $erroAssociacao ?: 'Não foi possível carregar as junções cadastradas.';
}

$inscritosPorEvento = [];
foreach ($juncoes as $juncao) {
    $inscritosPorEvento[$juncao['evento_id']] = ($inscritosPorEvento[$juncao['evento_id']] ?? 0) + 1;
}

$juncoesPorParticipante = [];
foreach ($juncoes as $juncao) {
    $juncoesPorParticipante[$juncao['participante_id']][] = $juncao;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>

  <a href="pagevento.php">Cadastrar Evento</a> <br>
         <a href="index.php">Cadastrar Participante</a> <br><br>

<form method="post" action="juntaos2.php">
    <label>participantes</label>
    <select name="participante" required>
        <?php foreach ($participantes as $participante): ?>
            <option value="<?= $participante['id'] ?>"><?= htmlspecialchars($participante['nome']) ?></option>
        <?php endforeach; ?>
    </select>

    <label>eventos</label>
    <select name="evento" required>
        <?php foreach ($eventos as $evento): 
            $eventoId = $evento['id'];
            $limite = (int) ($eventosPorId[$eventoId]['maxparticipantes'] ?? 0);
            $inscritos = $inscritosPorEvento[$eventoId] ?? 0;
            $limiteTexto = $limite === 0 ? 'Ilimitado' : $limite;
            $cheio = $limite > 0 && $inscritos >= $limite;
        ?>
            <option value="<?= $eventoId ?>"<?= $cheio ? ' disabled' : '' ?>>
                <?= htmlspecialchars($evento['nome']) ?> (<?= $inscritos ?>/<?= $limiteTexto ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <input type="hidden" name="action" value="cadastrar_juncao">
     <button type="submit">➕ Cadastrar Junção</button>

</form>

<?php if ($erroAssociacao): ?>
    <p style="color: red;"><?= htmlspecialchars($erroAssociacao) ?></p>
<?php endif; ?>

<?php foreach ($participantes as $participante): ?>
    <div class="participant-block">
        <strong><?= htmlspecialchars($participante['nome']) ?></strong>
        <?php $matriculas = $juncoesPorParticipante[$participante['id']] ?? []; ?>
        <?php if ($matriculas): ?>
            <div class="event-boxes">
                <?php
                    $eventosVistos = [];
                    foreach ($matriculas as $juncao):
                        if (in_array($juncao['evento_id'], $eventosVistos, true)) {
                            continue;
                        }
                        $eventosVistos[] = $juncao['evento_id'];
                ?>
                    <div class="event-box">
                        <div class="event-title"><?= htmlspecialchars($juncao['evento']) ?></div>
                        <?php
                            $eventoAtualId = $juncao['evento_id'];
                            $eventoAtual = $eventosPorId[$eventoAtualId] ?? ['nome' => 'Desconhecido', 'maxparticipantes' => 0];
                            $inscritos = $inscritosPorEvento[$eventoAtualId] ?? 0;
                            $limite = (int) ($eventoAtual['maxparticipantes'] ?? 0);
                            $limiteTexto = $limite === 0 ? 'Ilimitado' : $limite;
                            $lotado = $limite > 0 && $inscritos >= $limite;
                        ?>
                        <div class="event-details">
                            <p><?= htmlspecialchars($eventoAtual['nome']) ?></p>
                            <small>
                                <?= $inscritos ?> / <?= $limiteTexto ?><?= $lotado ? ' (lotado)' : '' ?>
                            </small>
                        </div>
                        <form method="post" action="juntaos2.php" onsubmit="return confirm('Deseja remover esta junção?')">
                            <input type="hidden" name="id_registro" value="<?= $juncao['id_registro'] ?>">
                            <input type="hidden" name="participante" value="<?= $participante['id'] ?>">
                            <input type="hidden" name="action" value="deletar_juncao">
                            <button type="submit">Excluir</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="helper">Nenhum evento associado ainda.</p>
        <?php endif; ?>
    </div>
<?php endforeach; ?>




</body>
</html>
