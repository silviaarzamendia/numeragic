// Tarot Calculator JavaScript
class TarotCalculator {
    constructor() {
        this.cards = {};
        this.filteredCards = [];
        this.selectedIndex = -1;
        
        this.init();
    }

    async init() {
        await this.loadCards();
        this.setupEventListeners();
    }

    async loadCards() {
        try {
            // Determinar idioma basado en la URL
            const path = window.location.pathname;
            let lang = 'es'; // default

            if (path.includes('/br/')) {
                lang = 'pt';
            } else if (path.includes('/en/')) {
                lang = 'en';
            }

            const basePath = window.BASE_PATH || '';
            const response = await fetch(`${basePath}/data/tarot/${lang}.json`);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            this.cards = await response.json();
        } catch (error) {
            console.error('Error loading cards:', error);
            this.showError('Error cargando las cartas. Por favor recarga la página.');
        }
    }

    setupEventListeners() {
        const searchInput = document.getElementById('cardSearch');
        const randomBtn = document.getElementById('randomCard');
        const clearBtn = document.getElementById('clearSearch');
        const resultsContainer = document.getElementById('searchResults');

        // Búsqueda en tiempo real
        searchInput.addEventListener('input', (e) => this.handleSearch(e.target.value));
        
        // Navegación con teclado
        searchInput.addEventListener('keydown', (e) => this.handleKeyboard(e));
        
        // Botón carta aleatoria
        randomBtn.addEventListener('click', () => this.drawRandomCard());
        
        // Botón limpiar
        clearBtn.addEventListener('click', () => this.clearSearch());

        // Cerrar resultados al hacer click fuera
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.search-container')) {
                resultsContainer.style.display = 'none';
            }
        });
    }

    handleSearch(query) {
        const resultsContainer = document.getElementById('searchResults');
        
        if (query.length < 1) {
            resultsContainer.style.display = 'none';
            return;
        }

        this.filteredCards = this.searchCards(query);
        this.selectedIndex = -1;
        this.displayResults();
    }

    searchCards(query) {
        const normalizedQuery = this.normalizeText(query);
        const results = [];

        // Buscar en Arcanos Mayores
        if (this.cards.majors) {
            Object.entries(this.cards.majors).forEach(([key, card]) => {
                if (this.matchesQuery(card, normalizedQuery, key)) {
                    results.push({
                        ...card,
                        id: `major-${key}`,
                        type: 'major',
                        number: key
                    });
                }
            });
        }

        // Buscar en Arcanos Menores
        if (this.cards.minors) {
            ['wands', 'cups', 'swords', 'pentacles'].forEach(suit => {
                if (this.cards.minors[suit]) {
                    Object.entries(this.cards.minors[suit]).forEach(([key, card]) => {
                        if (this.matchesQuery(card, normalizedQuery, key, suit)) {
                            results.push({
                                ...card,
                                id: `minor-${suit}-${key}`,
                                type: 'minor',
                                suit: suit,
                                number: key
                            });
                        }
                    });
                }
            });
        }

        return results.slice(0, 8); // Limitar a 8 resultados
    }

    matchesQuery(card, query, key, suit = '') {
        const cardName = this.normalizeText(card.name);
        const cardKeywords = this.normalizeText(card.keywords || '');
        const suitName = this.normalizeText(this.getSuitName(suit));
        
        // Buscar por número exacto
        if (query === key) return true;
        
        // Buscar por nombre
        if (cardName.includes(query)) return true;
        
        // Buscar por palabras clave
        if (cardKeywords.includes(query)) return true;
        
        // Buscar por palo
        if (suit && suitName.includes(query)) return true;
        
        // Buscar por rango (rey, reina, etc.)
        if (this.isCourtCard(key) && this.normalizeText(this.getCourtName(key)).includes(query)) {
            return true;
        }

        return false;
    }

    normalizeText(text) {
        return text.toLowerCase()
            .replace(/[áàäâ]/g, 'a')
            .replace(/[éèëê]/g, 'e')
            .replace(/[íìïî]/g, 'i')
            .replace(/[óòöô]/g, 'o')
            .replace(/[úùüû]/g, 'u')
            .replace(/[ñ]/g, 'n');
    }

    getSuitName(suit) {
        const suitNames = {
            'wands': 'bastos varas',
            'cups': 'copas',
            'swords': 'espadas',
            'pentacles': 'oros pentaculos'
        };
        return suitNames[suit] || '';
    }

    isCourtCard(key) {
        return ['page', 'knight', 'queen', 'king'].includes(key);
    }

    getCourtName(key) {
        const courtNames = {
            'page': 'paje sota',
            'knight': 'caballero',
            'queen': 'reina',
            'king': 'rey'
        };
        return courtNames[key] || '';
    }

    displayResults() {
        const resultsContainer = document.getElementById('searchResults');
        
        if (this.filteredCards.length === 0) {
            resultsContainer.style.display = 'none';
            return;
        }

        resultsContainer.innerHTML = this.filteredCards.map((card, index) => 
            `<div class="search-result-item ${index === this.selectedIndex ? 'selected' : ''}" 
                  data-index="${index}">
                ${this.getCardDisplayName(card)}
            </div>`
        ).join('');

        // Agregar event listeners
        resultsContainer.querySelectorAll('.search-result-item').forEach((item, index) => {
            item.addEventListener('click', () => this.selectCard(index));
        });

        resultsContainer.style.display = 'block';
    }

    getCardDisplayName(card) {
        if (card.type === 'major') {
            return `${card.number}. ${card.name}`;
        } else {
            return `${card.name}`;
        }
    }

    getSuitDisplayName(suit) {
        const displayNames = {
            'wands': 'Bastos',
            'cups': 'Copas', 
            'swords': 'Espadas',
            'pentacles': 'Oros'
        };
        return displayNames[suit] || suit;
    }

    handleKeyboard(e) {
        const resultsContainer = document.getElementById('searchResults');
        
        if (resultsContainer.style.display === 'none') return;

        switch (e.key) {
            case 'ArrowDown':
                e.preventDefault();
                this.selectedIndex = Math.min(this.selectedIndex + 1, this.filteredCards.length - 1);
                this.updateSelectedItem();
                break;
                
            case 'ArrowUp':
                e.preventDefault();
                this.selectedIndex = Math.max(this.selectedIndex - 1, 0);
                this.updateSelectedItem();
                break;
                
            case 'Enter':
                e.preventDefault();
                if (this.selectedIndex >= 0 && this.filteredCards[this.selectedIndex]) {
                    this.selectCard(this.selectedIndex);
                }
                break;
                
            case 'Escape':
                resultsContainer.style.display = 'none';
                this.selectedIndex = -1;
                break;
        }
    }

    updateSelectedItem() {
        const items = document.querySelectorAll('.search-result-item');
        items.forEach((item, index) => {
            item.classList.toggle('selected', index === this.selectedIndex);
        });
    }

    selectCard(index) {
        const card = this.filteredCards[index];
        this.displayCard(card);
        this.clearSearchResults();
    }

    drawRandomCard() {
        const allCards = [];
        
        // Agregar Arcanos Mayores
        if (this.cards.majors) {
            Object.entries(this.cards.majors).forEach(([key, card]) => {
                allCards.push({
                    ...card,
                    id: `major-${key}`,
                    type: 'major',
                    number: key
                });
            });
        }

        // Agregar Arcanos Menores
        if (this.cards.minors) {
            ['wands', 'cups', 'swords', 'pentacles'].forEach(suit => {
                if (this.cards.minors[suit]) {
                    Object.entries(this.cards.minors[suit]).forEach(([key, card]) => {
                        allCards.push({
                            ...card,
                            id: `minor-${suit}-${key}`,
                            type: 'minor',
                            suit: suit,
                            number: key
                        });
                    });
                }
            });
        }

        if (allCards.length === 0) {
            this.showError('No se encontraron cartas para mostrar.');
            return;
        }

        const randomIndex = Math.floor(Math.random() * allCards.length);
        const randomCard = allCards[randomIndex];
        
        // Actualizar input con nombre de la carta
        //document.getElementById('cardSearch').value = randomCard.name;
        document.getElementById('cardSearch').value = '';
        
        this.displayCard(randomCard);
    }

    displayCard(card) {
        const resultCard = document.getElementById('cardResult');
        const cardImage = document.getElementById('cardImage');
        const cardName = document.getElementById('cardName');
        const cardType = document.getElementById('cardType');
        const cardKeywords = document.getElementById('cardKeywords');
        const uprightMeaning = document.getElementById('uprightMeaning');
        const reversedMeaning = document.getElementById('reversedMeaning');

        // Construir ruta de imagen
        const imagePath = this.getImagePath(card);
        
        // Mostrar información
        cardImage.src = imagePath;
        cardImage.alt = card.name;
        cardName.textContent = card.name;
        cardType.textContent = this.getCardTypeText(card);
        cardKeywords.innerHTML = `<strong>Palabras clave:</strong> <span>${card.keywords || 'No disponible'}</span>`;
        uprightMeaning.textContent = card.upright || 'Significado no disponible';
        reversedMeaning.textContent = card.reversed || 'Significado invertido no disponible';

        // Mostrar resultado y botón limpiar
        resultCard.style.display = 'block';
        document.getElementById('clearSearch').style.display = 'inline-block';

        // Scroll suave al resultado con offset para el navbar
        const navbarHeight = 80; // Ajusta según la altura de tu navbar
        const elementPosition = resultCard.getBoundingClientRect().top + window.pageYOffset;
        const offsetPosition = elementPosition - navbarHeight;

        window.scrollTo({
            top: offsetPosition,
            behavior: 'smooth'
        });
    }

    getImagePath(card) {
        const basePath = window.BASE_PATH || '';
        if (card.type === 'major') {
            return `${basePath}/images/tarot/majors/${card.number}-${card.image || this.getSlugFromName(card.name)}.jpg`;
        } else {
            return `${basePath}/images/tarot/minors/${card.suit}/${card.number}-${card.suit}.jpg`;
        }
    }

    getSlugFromName(name) {
        return name.toLowerCase()
            .replace(/[áàäâ]/g, 'a')
            .replace(/[éèëê]/g, 'e')
            .replace(/[íìïî]/g, 'i')
            .replace(/[óòöô]/g, 'o')
            .replace(/[úùüû]/g, 'u')
            .replace(/[ñ]/g, 'n')
            .replace(/\s+/g, '-')
            .replace(/[^a-z0-9-]/g, '');
    }

    getCardTypeText(card) {
        if (card.type === 'major') {
            return 'Arcano Mayor';
        } else {
            const suitName = this.getSuitDisplayName(card.suit);
            return `Arcano Menor - ${suitName}`;
        }
    }

    clearSearch() {
        document.getElementById('cardSearch').value = '';
        document.getElementById('cardResult').style.display = 'none';
        document.getElementById('clearSearch').style.display = 'none';
        this.clearSearchResults();
    }

    clearSearchResults() {
        const resultsContainer = document.getElementById('searchResults');
        resultsContainer.style.display = 'none';
        resultsContainer.innerHTML = '';
        this.selectedIndex = -1;
    }

    showError(message) {
        // Crear modal de error simple
        const errorDiv = document.createElement('div');
        errorDiv.innerHTML = `
            <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                        background: rgba(0,0,0,0.5); z-index: 10000; display: flex; 
                        justify-content: center; align-items: center;">
                <div style="background: white; padding: 20px; border-radius: 8px; 
                           max-width: 400px; margin: 20px; text-align: center;">
                    <p style="color: #e53e3e; margin-bottom: 15px;">${message}</p>
                    <button onclick="this.closest('div').remove()" 
                            style="background: #667eea; color: white; border: none; 
                                   padding: 8px 16px; border-radius: 4px; cursor: pointer;">
                        Cerrar
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(errorDiv);
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    new TarotCalculator();
});