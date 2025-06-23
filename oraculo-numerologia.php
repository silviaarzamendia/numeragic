<?php
$page_title = "Oráculo Numerológico Gratuito | Preguntas y Respuestas Místicas - Numeragic";
$page_description = "Pregunta gratis al Oráculo de de la Numerología sobre amor, trabajo, dinero y más. Recibe guía de la numerología instantánea para entretenimiento. ¡Prueba ahora!";
$page_keywords = "oráculo numerológico gratuito, preguntas numerología gratis, respuestas numerológicas, guía numerológica entretenimiento, oráculo online gratuito, numerología gratis, preguntas místicas";
$current_page = "oraculo-numerologia";

include 'includes/header.php';
?>

<div class="container">
<header class="header">
    <h1>🔮 Oraculo Numerológico</h1>
    <p>Pregunta al universo de la numerología sobre cualquier aspecto de tu vida</p>
</header>
    <section class="calculator-section oracle">
        <div class="oracle-container">
            <form class="oracle-form" id="oracleForm">
                <div class="oracle-input-group">
                    <label for="consultArea" class="oracle-label">Elige un tema:</label>
                    <select id="consultArea" name="consultArea" class="oracle-select">
                        <option value="general">🌟 Consulta General</option>
                        <option value="amor">💕 Amor y Relaciones</option>
                        <option value="trabajo">💼 Trabajo y Carrera</option>
                        <option value="dinero">💰 Dinero y Abundancia</option>
                        <option value="familia">🏠 Familia y Hogar</option>
                        <option value="crecimiento">🌱 Crecimiento Personal</option>
                    </select>
                </div>
                
                <div class="oracle-question-prompt">
                    <p>Haz tu pregunta mentalmente y concéntrate en ella...</p>
                </div>
                
                <button type="button" class="oracle-btn" onclick="consultOracle()" id="oracleBtn">
                    🔮 Obtener respuesta
                </button>
            </form>
            
            <div class="oracle-crystal-container" id="crystalContainer">
                <div class="oracle-crystal-ball" id="crystalBall">
                    <img src="/images/magic-ball.webp" alt="Bola de cristal mística">
                    <div class="oracle-number-reveal" id="numberReveal"></div>
                </div>
            </div>
            
            <div class="oracle-result" id="result">
                <div class="oracle-result-card">
                    <div class="oracle-result-number" id="resultNumber"></div>
                    <div class="oracle-result-interpretation" id="resultInterpretation"></div>
                    <div class="oracle-result-area" id="resultArea"></div>
                    <button class="oracle-ask-again" onclick="resetOracle()">✨ Hacer otra pregunta</button>
                </div>
            </div>
        </div>
    </section>

    <script>
        const interpretations = {
            general: {
                1: "Es momento de tomar la iniciativa. Tu energía de liderazgo está en su punto más alto. Confía en tus instintos y da el primer paso.",
                2: "La colaboración y la paciencia serán tus mejores aliadas. No fuerces las situaciones, deja que fluyan naturalmente.",
                3: "Tu creatividad y capacidad de comunicación brillarán. Expresa tus ideas con confianza y optimismo.",
                4: "El trabajo constante y la disciplina te llevarán al éxito. Construye bases sólidas para el futuro.",
                5: "Los cambios y nuevas experiencias están llegando. Mantente flexible y abraza las oportunidades.",
                6: "El amor, la familia y la responsabilidad son prioritarios. Cuida de quienes te importan.",
                7: "Busca la sabiduría interior. Es momento de reflexión profunda y crecimiento espiritual.",
                8: "El éxito material y el reconocimiento están a tu alcance. Tu determinación dará frutos.",
                9: "Ayuda a otros y contribuye al bien común. Tu generosidad será recompensada.",
                11: "Tu intuición está extraordinariamente elevada. Confía en tus percepciones más profundas.",
                22: "Puedes manifestar grandes visiones en la realidad. Piensa en grande y actúa con propósito."
            },
            amor: {
                1: "Toma la iniciativa en el amor. Si estás soltero/a, atrévete a conquistar. Si tienes pareja, lidera con el ejemplo.",
                2: "La armonía y comprensión mutua fortalecerán tu relación. Escucha con el corazón abierto.",
                3: "La comunicación y la alegría renovarán la pasión. Expresa tus sentimientos sin temor.",
                4: "Construye relaciones sólidas basadas en la confianza y el compromiso. La estabilidad trae felicidad.",
                5: "Nuevas aventuras románticas o cambios positivos en tu relación actual se avecinan.",
                6: "El amor incondicional y la armonía familiar son tu fuerza. Cuida las relaciones cercanas.",
                7: "Conecta espiritualmente con tu pareja o busca a alguien que comprenda tu alma profunda.",
                8: "El reconocimiento y respeto mutuo elevarán tu relación a nuevos niveles de compromiso.",
                9: "Ama sin condiciones y perdona. Tu generosidad amorosa sanará heridas del pasado.",
                11: "Una conexión kármica especial está presente. Confía en los signos del destino en el amor.",
                22: "Puedes construir una relación extraordinaria y duradera que inspire a otros."
            },
            trabajo: {
                1: "Lidera proyectos nuevos y toma decisiones importantes. Tu capacidad de liderazgo será reconocida.",
                2: "Trabaja en equipo y busca socios confiables. La colaboración multiplicará tus resultados.",
                3: "Usa tu creatividad y habilidades comunicativas. Presenta tus ideas con entusiasmo y claridad.",
                4: "La perseverancia y el trabajo metódico te llevarán al éxito. Mantén la disciplina constante.",
                5: "Cambios profesionales positivos se acercan. Mantente abierto/a a nuevas oportunidades.",
                6: "Equilibra trabajo y vida personal. Tu responsabilidad será valorada por superiores.",
                7: "Desarrolla tu expertise y especialización. Tu sabiduría profesional será muy solicitada.",
                8: "Logros materiales importantes y ascensos están en camino. Tu ambición dará frutos.",
                9: "Contribuye al bien común a través de tu trabajo. Proyectos humanitarios te traerán satisfacción.",
                11: "Tu intuición profesional está muy aguda. Confía en tus corazonadas sobre decisiones laborales.",
                22: "Puedes crear algo duradero y significativo en tu carrera. Piensa en el impacto a largo plazo."
            },
            dinero: {
                1: "Invierte en ti mismo/a y en nuevas oportunidades. Tu independencia financiera está creciendo.",
                2: "Asociaciones financieras o inversiones conjuntas serán beneficiosas. Busca consejos de confianza.",
                3: "Diversifica tus fuentes de ingresos. Tu creatividad puede generar oportunidades económicas.",
                4: "Ahorra y construye patrimonio gradualmente. La estabilidad financiera requiere paciencia y disciplina.",
                5: "Cambios financieros positivos se aproximan. Mantente alerta a nuevas fuentes de ingresos.",
                6: "Equilibra gastos familiares y personales. Tu generosidad será recompensada económicamente.",
                7: "Invierte en tu educación y crecimiento personal. El conocimiento será tu mejor inversión.",
                8: "Grandes oportunidades financieras están llegando. Tu visión empresarial dará excelentes resultados.",
                9: "Dona y comparte tu abundancia. Lo que das generosamente regresará multiplicado.",
                11: "Confía en tu intuición financiera. Tus percepciones sobre inversiones serán muy certeras.",
                22: "Puedes construir una fortuna duradera. Piensa en inversiones a largo plazo y legado financiero."
            },
            familia: {
                1: "Toma el liderazgo en asuntos familiares. Tu iniciativa resolverá conflictos pendientes.",
                2: "La unión y cooperación familiar serán esenciales. Busca compromisos que beneficien a todos.",
                3: "Organiza reuniones familiares y mantén la comunicación abierta. La alegría regresará al hogar.",
                4: "Establece tradiciones y rutinas que fortalezcan los lazos familiares. La estabilidad es clave.",
                5: "Cambios positivos en la dinámica familiar. Nuevos miembros o mudanzas traerán renovación.",
                6: "Tu papel como cuidador/a familiar será fundamental. El amor incondicional sanará heridas.",
                7: "Busca la sabiduría ancestral y honra las tradiciones familiares. La espiritualidad unirá a todos.",
                8: "El éxito y reconocimiento familiar están llegando. Tu familia será motivo de orgullo.",
                9: "Perdona y sana relaciones familiares del pasado. Tu generosidad transformará el ambiente.",
                11: "Conexiones familiares profundas y especiales se revelarán. Confía en los lazos kármicos.",
                22: "Puedes crear un legado familiar duradero. Tu influencia positiva marcará generaciones."
            },
            crecimiento: {
                1: "Comienza un nuevo capítulo de autodescubrimiento. Tu autenticidad es tu mayor fortaleza.",
                2: "Desarrolla tu inteligencia emocional y empatía. Las relaciones serán tu escuela de crecimiento.",
                3: "Expresa tu creatividad y alegría de vivir. Tu optimismo inspirará a otros a crecer también.",
                4: "Construye hábitos sólidos y disciplina personal. El crecimiento constante requiere estructura.",
                5: "Abraza los cambios como oportunidades de evolución. Tu adaptabilidad es una gran virtud.",
                6: "Cultiva el amor propio y la compasión hacia otros. Tu corazón es tu guía más sabia.",
                7: "Profundiza en tu espiritualidad y sabiduría interior. La meditación acelerará tu evolución.",
                8: "Desarrolla tu poder personal y confianza. Tu capacidad de manifestar es extraordinaria.",
                9: "Sirve a otros como parte de tu crecimiento. Tu evolución beneficiará a toda la humanidad.",
                11: "Tu intuición espiritual está despertando. Confía en tus dones psíquicos y percepciones elevadas.",
                22: "Estás destinado/a a ser un maestro/a espiritual. Tu crecimiento inspirará transformaciones masivas."
            },

        };

        const areaNames = {
            general: "Consulta General",
            amor: "Amor y Relaciones",
            trabajo: "Trabajo y Carrera", 
            dinero: "Dinero y Abundancia",
            familia: "Familia y Hogar",
            crecimiento: "Crecimiento Personal",
            decisiones: "Decisiones Importantes"
        };

        function consultOracle() {
            const btn = document.getElementById('oracleBtn');
            const crystalContainer = document.getElementById('crystalContainer');
            const crystalBall = document.getElementById('crystalBall');
            const numberReveal = document.getElementById('numberReveal');
            const result = document.getElementById('result');
            
            // Deshabilitar botón
            btn.disabled = true;
            btn.textContent = '🔮 Consultando...';
            
            // Mostrar bola de cristal
            crystalContainer.classList.add('show');
            
            setTimeout(() => {
                // Animar bola de cristal
                crystalBall.classList.add('consulting');
                
                setTimeout(() => {
                    // Generar número (1-9 más números maestros 11, 22)
                    const numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 11, 22];
                    const randomNumber = numbers[Math.floor(Math.random() * numbers.length)];
                    
                    // Mostrar número en la bola
                    numberReveal.textContent = randomNumber;
                    numberReveal.classList.add('show');
                    
                    setTimeout(() => {
                        // Mostrar resultado
                        showResult(randomNumber);
                        
                        // Restaurar botón
                        btn.disabled = false;
                        btn.textContent = '🔮 Obtener respuesta';
                        crystalBall.classList.remove('consulting');
                        
                    }, 1000);
                }, 1000);
            }, 500);
        }

        function showResult(number) {
            const area = document.getElementById('consultArea').value;
            const resultDiv = document.getElementById('result');
            const resultNumber = document.getElementById('resultNumber');
            const resultInterpretation = document.getElementById('resultInterpretation');
            const resultArea = document.getElementById('resultArea');
            
            resultNumber.textContent = `Tu número es: ${number}`;
            resultInterpretation.textContent = interpretations[area][number];
            resultArea.textContent = `Área consultada: ${areaNames[area]}`;
            
            resultDiv.classList.add('show');
        }

        function resetOracle() {
            const crystalContainer = document.getElementById('crystalContainer');
            const numberReveal = document.getElementById('numberReveal');
            const result = document.getElementById('result');
            
            // Ocultar elementos
            crystalContainer.classList.remove('show');
            numberReveal.classList.remove('show');
            result.classList.remove('show');
            
            // Limpiar número
            setTimeout(() => {
                numberReveal.textContent = '';
            }, 500);

            // Scroll suave hasta arriba
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // Inicialización
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🔮 Oráculo Numerológico cargado correctamente');
        });
    </script>

<?php include 'includes/footer.php'; ?>

</body>
</html>