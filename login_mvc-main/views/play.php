<?php /** @var array $question */ /** @var array $options */ ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Pregunta</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <div class="card quiz-card">
    
    <!-- Header: progreso + vidas -->
    <div class="quiz-top">
      <div>
        <div class="quiz-step">Pregunta <?php echo (int)($current ?? 1); ?> de <?php echo (int)($total ?? 10); ?></div>
        <div class="progress">
          <div class="progress-bar" style="width: <?php echo (float)($progress ?? 0); ?>%"></div>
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

    <h2><?php echo htmlspecialchars($question['text']); ?></h2>

    <form action="index.php?action=answer" method="post" class="quiz-options">
      <?php foreach ($options as $op): ?>
        <label class="option">
          <input type="radio" name="option_id" value="<?php echo (int)$op['id']; ?>" required>
          <span><?php echo htmlspecialchars($op['text']); ?></span>
        </label>
      <?php endforeach; ?>
      <button type="submit" class="btn primary">Responder</button>
    </form>

    <p><a href="index.php?action=dashboard">← Volver al dashboard</a></p>
  </div>
</body>
</html>
