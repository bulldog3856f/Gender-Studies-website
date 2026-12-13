<?php
  require_once(__DIR__ . "/../pageElements/sessionStart.php");
?>
<!DOCTYPE html>
<html>

<head>
  <?php
    include(__DIR__ . "/../pageElements/metadata.php")
  ?>
</head>

<body>
  <main>
    <section class="hero-section text-center">
      <div class="container py-4" aria-live="polite">
        <h1 class="display-4" id="resultTitle">Quiz-Ergebnis</h1>
        <p id="correctAnswer"></p>
        <p class="lead" id="questionInfoText"></p>
        <p><a id="materialLink" class="d-none" target="_blank" rel="noopener noreferrer"></a></p>
        <a class="btn border  border-black btn-lg" id="nextQuestion" href="produkte.php">continue</a>
        <a class="btn border  border-black btn-lg d-none" id="finalResultsButton" href="finalResults.php">View final results</a>
      </div>
    </section>
  </main>

  <?php
    include(__DIR__ . "/../pageElements/footer.html")
  ?>

  <script>
    const lastAnswer = sessionStorage.getItem('quiz:lastAnswerCorrect');
    const questionIndex = Number(sessionStorage.getItem('quiz:index') || '0');
    const questionTotal = Number(sessionStorage.getItem('quiz:total') || '0');
    const resultTitle = document.getElementById('resultTitle');
    const nextQuestion = document.getElementById('nextQuestion');
    const finalResultsButton = document.getElementById('finalResultsButton');
    const materialLink = document.getElementById('materialLink');

    window.answerWasCorrect = lastAnswer === null ? null : lastAnswer === 'true';
    document.getElementById('questionInfoText').textContent =
      sessionStorage.getItem('quiz:lastInfotext') || '';

    if (window.answerWasCorrect !== null) {
      resultTitle.textContent = window.answerWasCorrect ? 'Correct!' : 'not correct';
      document.getElementById('correctAnswer').textContent =
        `Richtige Antwort: ${sessionStorage.getItem('quiz:lastCorrectAnswer') || ''}`;
    }

    const materialUrl = sessionStorage.getItem('quiz:lastLinkInfomaterial') || '';
    if (materialUrl) {
      materialLink.textContent = materialUrl;
      materialLink.classList.remove('d-none');

      if (/^https?:\/\/[^\s]+$/i.test(materialUrl)) {
        materialLink.href = materialUrl;
      }
    }

    const quizFinished = questionTotal > 0 && questionIndex >= questionTotal;
    if (quizFinished) {
      nextQuestion.classList.add('d-none');
      finalResultsButton.classList.remove('d-none');
      sessionStorage.setItem('quiz:active', 'false');
    }
  </script>
</body>

</html>
