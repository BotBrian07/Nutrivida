/**
 * herramientas.js - NutriVida
 * Calculadora de calorías, cuestionario de hábitos y navegación por pasos.
 * Compartido entre Index.php e Inicio.php
 */

// ==========================================
// CALCULADORA DE CALORÍAS
// ==========================================
const calorieForm = document.getElementById('calorie-calculator');
const calorieResult = document.getElementById('calorie-result');

if (calorieForm) {
  calorieForm.addEventListener('submit', function (e) {
    e.preventDefault();

    const age = parseInt(document.getElementById('age').value);
    const gender = document.getElementById('gender').value;
    const weight = parseFloat(document.getElementById('weight').value);
    const height = parseFloat(document.getElementById('height').value);
    const activityLevel = parseFloat(document.getElementById('activity-level').value);

    let bmr;

    // Fórmula de Harris-Benedict
    if (gender === 'male') {
      bmr = 88.362 + (13.397 * weight) + (4.799 * height) - (5.677 * age);
    } else {
      bmr = 447.593 + (9.247 * weight) + (3.098 * height) - (4.330 * age);
    }

    // Cálculo de calorías según nivel de actividad
    const maintenanceCalories = Math.round(bmr * activityLevel);
    const loseCalories = Math.round(maintenanceCalories * 0.85);
    const gainCalories = Math.round(maintenanceCalories * 1.15);

    document.getElementById('maintain-calories').textContent = maintenanceCalories;
    document.getElementById('lose-calories').textContent = loseCalories;
    document.getElementById('gain-calories').textContent = gainCalories;

    calorieResult.style.display = 'block';

    // Guardar en localStorage
    const calorieData = {
      age, gender, weight, height, activityLevel,
      maintenanceCalories, loseCalories, gainCalories
    };
    localStorage.setItem('nutrividaCalorieData', JSON.stringify(calorieData));
  });
}

// ==========================================
// CUESTIONARIO DE HÁBITOS
// ==========================================
const habitQuiz = document.getElementById('habit-quiz');
const habitResult = document.getElementById('habit-result');
const habitScoreBar = document.getElementById('habit-score-bar');
const habitRecommendations = document.getElementById('habit-recommendations');

if (habitQuiz) {
  habitQuiz.addEventListener('submit', function (e) {
    e.preventDefault();

    const q1Value = parseInt(document.querySelector('input[name="question1"]:checked').value);
    const q2Value = parseInt(document.querySelector('input[name="question2"]:checked').value);
    const q3Value = parseInt(document.querySelector('input[name="question3"]:checked').value);
    const q4Value = parseInt(document.querySelector('input[name="question4"]:checked').value);
    const q5Value = parseInt(document.querySelector('input[name="question5"]:checked').value);

    const totalScore = q1Value + q2Value + q3Value + q4Value + q5Value;
    const scorePercentage = Math.round((totalScore / 20) * 100);

    // Actualizar barra de progreso
    habitScoreBar.style.width = `${scorePercentage}%`;
    habitScoreBar.setAttribute('aria-valuenow', scorePercentage);

    // Color según puntuación
    if (scorePercentage < 50) {
      habitScoreBar.classList.remove('bg-success', 'bg-warning');
      habitScoreBar.classList.add('bg-danger');
    } else if (scorePercentage < 75) {
      habitScoreBar.classList.remove('bg-success', 'bg-danger');
      habitScoreBar.classList.add('bg-warning');
    } else {
      habitScoreBar.classList.remove('bg-danger', 'bg-warning');
      habitScoreBar.classList.add('bg-success');
    }

    // Recomendaciones personalizadas
    habitRecommendations.innerHTML = '';

    if (q1Value <= 2) addRecommendation('Intenta aumentar el consumo de frutas y verduras a al menos 5 porciones diarias.');
    if (q2Value <= 2) addRecommendation('Incrementa tu consumo de agua a 8 vasos diarios como mínimo.');
    if (q3Value <= 2) addRecommendation('Reduce el consumo de comidas procesadas y fast food. Prepara más comidas en casa.');
    if (q4Value <= 2) addRecommendation('Aumenta tu nivel de actividad física. Intenta realizar al menos 30 minutos de ejercicio 3-5 días por semana.');
    if (q5Value <= 2) addRecommendation('Planifica tus comidas con antelación. Esto te ayudará a mantener una alimentación más equilibrada.');

    if (totalScore >= 16) {
      addRecommendation('¡Felicidades! Tus hábitos alimenticios son muy buenos. Continúa así y considera consultar a un nutricionista para optimizar aún más tu alimentación.');
    }

    habitResult.style.display = 'block';

    // Limpiar formulario
    habitQuiz.reset();
    if (typeof prevQuizStep === 'function') {
      prevQuizStep(1);
    }

    // Guardar en localStorage
    const habitData = {
      q1: q1Value, q2: q2Value, q3: q3Value, q4: q4Value, q5: q5Value,
      totalScore, scorePercentage
    };
    localStorage.setItem('nutrividaHabitData', JSON.stringify(habitData));
  });

  function addRecommendation(text) {
    const li = document.createElement('li');
    li.className = 'mb-2';
    li.textContent = text;
    habitRecommendations.appendChild(li);
  }
}

// ==========================================
// NAVEGACIÓN POR PASOS DEL QUIZ
// ==========================================
function nextQuizStep(step) {
  let currentStep = step - 1;
  let isValid = true;

  if (currentStep === 1) {
    if (!document.querySelector('input[name="question1"]:checked') || !document.querySelector('input[name="question2"]:checked')) {
      if (typeof NV !== 'undefined') {
        NV.warning('Por favor, responde todas las preguntas de esta sección antes de continuar.');
      } else {
        alert('Por favor, responde todas las preguntas de esta sección antes de continuar.');
      }
      isValid = false;
    }
  } else if (currentStep === 2) {
    if (!document.querySelector('input[name="question3"]:checked') || !document.querySelector('input[name="question4"]:checked')) {
      if (typeof NV !== 'undefined') {
        NV.warning('Por favor, responde todas las preguntas de esta sección antes de continuar.');
      } else {
        alert('Por favor, responde todas las preguntas de esta sección antes de continuar.');
      }
      isValid = false;
    }
  }

  if (isValid) {
    document.querySelectorAll('.quiz-step').forEach(el => el.style.display = 'none');
    const nextStep = document.getElementById('quiz-step-' + step);
    if (nextStep) nextStep.style.display = 'block';
  }
}

function prevQuizStep(step) {
  document.querySelectorAll('.quiz-step').forEach(el => el.style.display = 'none');
  const prevStep = document.getElementById('quiz-step-' + step);
  if (prevStep) prevStep.style.display = 'block';
}
