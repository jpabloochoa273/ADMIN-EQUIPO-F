<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Resultado</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <div class="card result-card">

    <?php if (!empty($questionText)): ?>
      <h3>Pregunta:</h3>
      <p><strong><?php echo htmlspecialchars($questionText); ?></strong></p>

      <?php if (!empty($message)): ?>
        <div class="pill <?php echo (strpos($message, 'Correcto') !== false) ? 'ok' : 'bad'; ?>">
          <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>

      <!-- vidas restantes en el resultado -->
      <div class="lives lives-inline">
        <?php 
          $l = $_SESSION['lives'] ?? 3;
          for ($i=1; $i<=3; $i++):
            $dead = $i > $l ? 'dead' : '';
        ?>
          <span class="heart <?php echo $dead; ?>">❤️</span>
        <?php endfor; ?>
      </div>
      <hr>
    <?php endif; ?>

    <?php
      $count  = $_SESSION['quiz_count'] ?? 0;
      $total  = $_SESSION['quiz_total'] ?? 10;
      $score  = $_SESSION['quiz_score'] ?? 0;
      $endedBy= $_SESSION['ended_by'] ?? null;

      // $isLast lo setea answer(); si no viene, deduzco
      if (!isset($isLast)) { $isLast = ($count >= $total) || (($endedBy) === 'lives'); }

      if ($isLast):
        $calif = round(($score / max(1,$total)) * 10, 1);
        if ($calif < 7)      $feedback = "😔 Tu calificación final es $calif. Reprobado, ¡puedes mejorar!";
        elseif ($calif < 9)  $feedback = "🙂 Tu calificación final es $calif. ¡Muy bien!";
        else                 $feedback = "🏆 Tu calificación final es $calif. ¡Excelente!";

        if ($endedBy === 'lives') {
          $feedback = "🫤 Te quedaste sin vidas. " . $feedback;
        }
    ?>
      <h3>Resultado Final</h3>
      <div class="final-box">
        <p><?php echo htmlspecialchars($feedback); ?></p>
        <p>Puntaje: <?php echo (int)$score; ?> / <?php echo (int)$total; ?></p>
        <div class="progress big">
          <div class="progress-bar" style="width: <?php echo ($score/$total)*100; ?>%"></div>
        </div>
      </div>

      <div class="cta-row">
        <a class="btn primary" href="index.php?action=restart">Reiniciar juego</a>
        <a class="btn" href="index.php?action=dashboard">Volver al Dashboard</a>
      </div>
    <?php else: ?>
      <div class="quiz-foot">
        <div>
          <div class="quiz-step">Pregunta <?php echo (int)$count; ?> de <?php echo (int)$total; ?></div>
          <div class="progress">
            <div class="progress-bar" style="width: <?php echo ($count/$total)*100; ?>%"></div>
          </div>
        </div>
        <div class="lives">
          <?php 
            $l = $_SESSION['lives'] ?? 3;
            for ($i=1; $i<=3; $i++):
              $dead = $i > $l ? 'dead' : '';
          ?>
            <span class="heart <?php echo $dead; ?>">❤️</span>
          <?php endfor; ?>
        </div>
      </div>

      <div class="cta-row">
        <a class="btn primary" href="index.php?action=play">Siguiente pregunta</a>
        <a class="btn" href="index.php?action=dashboard">Volver al dashboard</a>
      </div>
    <?php endif; ?>

  </div>
</body>
</html>
