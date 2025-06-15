function letterToNumber(letter) {
    const values = {
        'A': 1, 'B': 2, 'C': 3, 'D': 4, 'E': 5, 'F': 6, 'G': 7, 'H': 8, 'I': 9,
        'J': 1, 'K': 2, 'L': 3, 'M': 4, 'N': 5, 'O': 6, 'P': 7, 'Q': 8, 'R': 9,
        'S': 1, 'T': 2, 'U': 3, 'V': 4, 'W': 5, 'X': 6, 'Y': 7, 'Z': 8
    };
    return values[letter.toUpperCase()] || 0;
}

function reduceToSingleDigit(number) {
    while (number > 9 && number !== 11 && number !== 22 && number !== 33) {
        number = number.toString().split('').reduce((sum, digit) => sum + parseInt(digit), 0);
    }
    return number;
}

function calculateNumerology() {
    const name = document.getElementById('companyName').value.trim();
    
    if (!name) {
        alert('Por favor, ingresa el nombre de tu empresa');
        return;
    }

    // Calcular la suma de todas las letras
    let sum = 0;
    for (let char of name) {
        if (char.match(/[A-Za-z]/)) {
            sum += letterToNumber(char);
        }
    }

    // Reducir a un solo dígito (excepto números maestros)
    const finalNumber = reduceToSingleDigit(sum);

    // Mostrar resultado
    document.getElementById('resultName').textContent = name;
    document.getElementById('numerologyNumber').textContent = finalNumber;
    document.getElementById('meaningContent').innerHTML = getMeaning(finalNumber);
    document.getElementById('result').style.display = 'block';

    // 🎯 AGREGAR AQUÍ - Evento para GTM
    gtag('event', 'calculator_used', {
        'calculator_type': 'business',
        'page_location': 'empresas',
        'company_name_length': companyName.length,
        'result_number': finalNumber
    });
    
    // Scroll al resultado
    document.getElementById('result').scrollIntoView({ behavior: 'smooth' });
}

function getMeaning(number) {
    const meanings = {
        1: {
            title: "El Líder Innovador",
            description: "Tu empresa tiene la energía del liderazgo y la innovación. Es perfecta para ser pionera en su industria.",
            characteristics: [
                { label: "Fortalezas", value: "Liderazgo, innovación, independencia" },
                { label: "Tipo de negocio", value: "Startups, tecnología, consultoría" },
                { label: "Energía", value: "Dinámica y emprendedora" },
                { label: "Potencial", value: "Muy alto para liderar mercados" }
            ],
            advice: "Esta empresa está destinada a ser número uno en su campo. Enfócate en la innovación y no temas tomar riesgos calculados."
        },
        2: {
            title: "El Colaborador Diplomático",
            description: "Tu empresa vibra con energía de cooperación y diplomacia. Excelente para negocios que requieren trabajo en equipo.",
            characteristics: [
                { label: "Fortalezas", value: "Cooperación, diplomacia, sensibilidad" },
                { label: "Tipo de negocio", value: "Servicios, mediación, partnerships" },
                { label: "Energía", value: "Armoniosa y colaborativa" },
                { label: "Potencial", value: "Excelente para alianzas estratégicas" }
            ],
            advice: "Aprovecha la energía colaborativa. Los partnerships y joint ventures serán clave para tu éxito."
        },
        3: {
            title: "El Comunicador Creativo",
            description: "Tu empresa tiene una energía creativa y comunicativa extraordinaria. Perfecta para industrias creativas.",
            characteristics: [
                { label: "Fortalezas", value: "Creatividad, comunicación, optimismo" },
                { label: "Tipo de negocio", value: "Marketing, arte, entretenimiento" },
                { label: "Energía", value: "Alegre y expresiva" },
                { label: "Potencial", value: "Alto en industrias creativas" }
            ],
            advice: "Tu empresa brillará en marketing y comunicación. La creatividad será tu diferenciador clave."
        },
        4: {
            title: "El Constructor Estable",
            description: "Tu empresa emana estabilidad y confiabilidad. Ideal para negocios que requieren solidez y confianza.",
            characteristics: [
                { label: "Fortalezas", value: "Estabilidad, organización, confiabilidad" },
                { label: "Tipo de negocio", value: "Construcción, finanzas, manufactura" },
                { label: "Energía", value: "Sólida y confiable" },
                { label: "Potencial", value: "Excelente para crecimiento sostenido" }
            ],
            advice: "Construye sobre bases sólidas. La confianza y la calidad serán tus mejores herramientas de marketing."
        },
        5: {
            title: "El Aventurero Dinámico",
            description: "Tu empresa vibra con energía de libertad y cambio. Perfecta para industrias dinámicas y en evolución.",
            characteristics: [
                { label: "Fortalezas", value: "Adaptabilidad, libertad, dinamismo" },
                { label: "Tipo de negocio", value: "Viajes, tecnología, comercio" },
                { label: "Energía", value: "Versátil y adaptable" },
                { label: "Potencial", value: "Alto en mercados cambiantes" }
            ],
            advice: "Mantente flexible y adaptable. Los cambios del mercado serán oportunidades para ti."
        },
        6: {
            title: "El Cuidador Responsable",
            description: "Tu empresa tiene energía de servicio y responsabilidad. Excelente para negocios centrados en el bienestar.",
            characteristics: [
                { label: "Fortalezas", value: "Responsabilidad, cuidado, servicio" },
                { label: "Tipo de negocio", value: "Salud, educación, familia" },
                { label: "Energía", value: "Nutritiva y protectora" },
                { label: "Potencial", value: "Muy alto en servicios humanos" }
            ],
            advice: "Enfócate en el servicio al cliente y la responsabilidad social. Tu empresa puede hacer una diferencia real."
        },
        7: {
            title: "El Analista Especializado",
            description: "Tu empresa vibra con energía de análisis y especialización. Ideal para nichos específicos y expertise técnico.",
            characteristics: [
                { label: "Fortalezas", value: "Análisis, especialización, precisión" },
                { label: "Tipo de negocio", value: "Investigación, tecnología, consultoría" },
                { label: "Energía", value: "Analítica y especializada" },
                { label: "Potencial", value: "Excelente en nichos específicos" }
            ],
            advice: "Conviértete en el experto de tu industria. La especialización profunda será tu ventaja competitiva."
        },
        8: {
            title: "El Magnate del Éxito",
            description: "Tu empresa tiene energía de éxito material y logros. Perfecta para generar abundancia y reconocimiento.",
            characteristics: [
                { label: "Fortalezas", value: "Éxito material, autoridad, logros" },
                { label: "Tipo de negocio", value: "Finanzas, bienes raíces, corporativo" },
                { label: "Energía", value: "Poderosa y ambiciosa" },
                { label: "Potencial", value: "Muy alto para grandes logros" }
            ],
            advice: "Piensa en grande. Tu empresa tiene potencial para logros materiales significativos y reconocimiento."
        },
        9: {
            title: "El Visionario Humanitario",
            description: "Tu empresa vibra con energía de servicio universal y visión amplia. Ideal para impacto social positivo.",
            characteristics: [
                { label: "Fortalezas", value: "Visión universal, servicio, compasión" },
                { label: "Tipo de negocio", value: "ONGs, impacto social, global" },
                { label: "Energía", value: "Inspiradora y universal" },
                { label: "Potencial", value: "Alto para impacto global" }
            ],
            advice: "Tu empresa puede tener un impacto positivo en el mundo. Enfócate en la visión a largo plazo y el bien común."
        },
        11: {
            title: "El Maestro Inspirador (Número Maestro)",
            description: "¡Número maestro! Tu empresa tiene energía de inspiración y maestría espiritual. Potencial de liderazgo visionario.",
            characteristics: [
                { label: "Fortalezas", value: "Inspiración, intuición, liderazgo espiritual" },
                { label: "Tipo de negocio", value: "Coaching, espiritualidad, innovación" },
                { label: "Energía", value: "Inspiracional y visionaria" },
                { label: "Potencial", value: "Extraordinario para inspirar cambios" }
            ],
            advice: "Tu empresa puede inspirar y transformar industrias completas. Confía en tu intuición y visión única."
        },
        22: {
            title: "El Maestro Constructor (Número Maestro)",
            description: "¡Número maestro! Tu empresa combina visión con capacidad de materialización. Potencial para construir algo duradero.",
            characteristics: [
                { label: "Fortalezas", value: "Visión práctica, construcción, materialización" },
                { label: "Tipo de negocio", value: "Grandes proyectos, infraestructura" },
                { label: "Energía", value: "Visionaria y práctica" },
                { label: "Potencial", value: "Extraordinario para grandes logros" }
            ],
            advice: "Tu empresa puede construir algo que perdure en el tiempo. Combina tu visión con acción práctica."
        },
        33: {
            title: "El Maestro Sanador (Número Maestro)",
            description: "¡Número maestro! Tu empresa tiene energía de sanación y servicio universal. Potencial de impacto transformador.",
            characteristics: [
                { label: "Fortalezas", value: "Sanación, servicio universal, compasión" },
                { label: "Tipo de negocio", value: "Salud, bienestar, transformación" },
                { label: "Energía", value: "Sanadora y transformadora" },
                { label: "Potencial", value: "Extraordinario para cambio positivo" }
            ],
            advice: "Tu empresa puede sanar y transformar vidas. El servicio desinteresado será tu camino al éxito."
        }
    };

    const meaning = meanings[number];
    
    let html = `
        <h3>${meaning.title}</h3>
        <p><strong>Descripción:</strong> ${meaning.description}</p>
        <div class="characteristics">
    `;
    
    meaning.characteristics.forEach(char => {
        html += `
            <div class="char-item">
                <strong>${char.label}</strong>
                <span>${char.value}</span>
            </div>
        `;
    });
    
    html += `
        </div>
        <p style="margin-top: 20px; font-style: italic; color: #667eea;"><strong>Consejo:</strong> ${meaning.advice}</p>
    `;
    
    return html;
}

// Permitir calcular con Enter
document.getElementById('companyName').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        calculateNumerology();
    }
});