<?php
// Загрузка стилей родительской темы И темной темы
add_action('wp_enqueue_scripts', 'dance_pulse_enqueue_styles');
function dance_pulse_enqueue_styles() {
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('child-style', get_stylesheet_uri(), array('parent-style'), time());
}

// Шорткод интерактивного расписания: [pulse_schedule]
add_shortcode('pulse_schedule', 'pulse_schedule_shortcode');
function pulse_schedule_shortcode() {
    ob_start();
    ?>
    <div class="pulse-schedule-wrapper">
        <!-- Панель кнопок-фильтров -->
        <div class="pulse-filters">
            <div class="pulse-filter-group" id="filter-directions">
                <button type="button" class="pulse-filter-btn active" data-filter="all">Все направления</button>
                <button type="button" class="pulse-filter-btn" data-filter="heels">High Heels</button>
                <button type="button" class="pulse-filter-btn" data-filter="hiphop">Hip-Hop</button>
                <button type="button" class="pulse-filter-btn" data-filter="contemp">Contemporary</button>
            </div>
            <div class="pulse-filter-divider"></div>
            <div class="pulse-filter-group" id="filter-levels">
                <button type="button" class="pulse-filter-btn active" data-filter="all">Все уровни</button>
                <button type="button" class="pulse-filter-btn" data-filter="start">Начинающие</button>
                <button type="button" class="pulse-filter-btn" data-filter="pro">Продвинутые</button>
            </div>
        </div>

        <!-- Сетка карточек занятий -->
        <div class="pulse-cards-grid" id="pulse-schedule-grid">
            
            <!-- High Heels Start -->
            <div class="pulse-card" data-style="heels" data-level="start">
                <div class="pulse-card-header">
                    <span class="pulse-badge pulse-badge-start">Начинающие</span>
                    <span class="pulse-style-tag">High Heels</span>
                </div>
                <h3 class="pulse-card-title">High Heels Basic</h3>
                <div class="pulse-card-info">
                    <div class="pulse-info-row">
                        <span class="pulse-icon">📅</span>
                        <span>Пн / Ср в 19:00</span>
                    </div>
                    <div class="pulse-info-row">
                        <span class="pulse-icon">👤</span>
                        <span>Педагог: Анна Соколова</span>
                    </div>
                </div>
                <a href="#booking" class="pulse-card-btn">Записаться</a>
            </div>

            <!-- High Heels Pro -->
            <div class="pulse-card" data-style="heels" data-level="pro">
                <div class="pulse-card-header">
                    <span class="pulse-badge pulse-badge-pro">Продвинутые</span>
                    <span class="pulse-style-tag">High Heels</span>
                </div>
                <h3 class="pulse-card-title">High Heels Pro Choreography</h3>
                <div class="pulse-card-info">
                    <div class="pulse-info-row">
                        <span class="pulse-icon">📅</span>
                        <span>Пт в 20:00, Вс в 18:00</span>
                    </div>
                    <div class="pulse-info-row">
                        <span class="pulse-icon">👤</span>
                        <span>Педагог: Анна Соколова</span>
                    </div>
                </div>
                <a href="#booking" class="pulse-card-btn">Записаться</a>
            </div>

            <!-- Hip-Hop Start -->
            <div class="pulse-card" data-style="hiphop" data-level="start">
                <div class="pulse-card-header">
                    <span class="pulse-badge pulse-badge-start">Начинающие</span>
                    <span class="pulse-style-tag">Hip-Hop</span>
                </div>
                <h3 class="pulse-card-title">Hip-Hop Basic & Groove</h3>
                <div class="pulse-card-info">
                    <div class="pulse-info-row">
                        <span class="pulse-icon">📅</span>
                        <span>Вт / Чт в 18:30</span>
                    </div>
                    <div class="pulse-info-row">
                        <span class="pulse-icon">👤</span>
                        <span>Педагог: Максим Волков</span>
                    </div>
                </div>
                <a href="#booking" class="pulse-card-btn">Записаться</a>
            </div>

            <!-- Hip-Hop Pro -->
            <div class="pulse-card" data-style="hiphop" data-level="pro">
                <div class="pulse-card-header">
                    <span class="pulse-badge pulse-badge-pro">Продвинутые</span>
                    <span class="pulse-style-tag">Hip-Hop</span>
                </div>
                <h3 class="pulse-card-title">Hip-Hop Pro Intensive</h3>
                <div class="pulse-card-info">
                    <div class="pulse-info-row">
                        <span class="pulse-icon">📅</span>
                        <span>Сб в 15:00 (2 часа)</span>
                    </div>
                    <div class="pulse-info-row">
                        <span class="pulse-icon">👤</span>
                        <span>Педагог: Максим Волков</span>
                    </div>
                </div>
                <a href="#booking" class="pulse-card-btn">Записаться</a>
            </div>

            <!-- Contemporary Start -->
            <div class="pulse-card" data-style="contemp" data-level="start">
                <div class="pulse-card-header">
                    <span class="pulse-badge pulse-badge-start">Начинающие</span>
                    <span class="pulse-style-tag">Contemporary</span>
                </div>
                <h3 class="pulse-card-title">Contemporary База & Партер</h3>
                <div class="pulse-card-info">
                    <div class="pulse-info-row">
                        <span class="pulse-icon">📅</span>
                        <span>Вс в 12:00</span>
                    </div>
                    <div class="pulse-info-row">
                        <span class="pulse-icon">👤</span>
                        <span>Педагог: Ольга Гурулёва</span>
                    </div>
                </div>
                <a href="#booking" class="pulse-card-btn">Записаться</a>
            </div>

            <!-- Contemporary Pro -->
            <div class="pulse-card" data-style="contemp" data-level="pro">
                <div class="pulse-card-header">
                    <span class="pulse-badge pulse-badge-pro">Продвинутые</span>
                    <span class="pulse-style-tag">Contemporary</span>
                </div>
                <h3 class="pulse-card-title">Contemporary Pro Lab</h3>
                <div class="pulse-card-info">
                    <div class="pulse-info-row">
                        <span class="pulse-icon">📅</span>
                        <span>Ср в 20:30, Сб в 17:00</span>
                    </div>
                    <div class="pulse-info-row">
                        <span class="pulse-icon">👤</span>
                        <span>Педагог: Ольга Гурулёва</span>
                    </div>
                </div>
                <a href="#booking" class="pulse-card-btn">Записаться</a>
            </div>

        </div>
    </div>

    <style>
    .pulse-schedule-wrapper {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        box-sizing: border-box;
    }
    .pulse-filters {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-bottom: 30px;
    }
    .pulse-filter-group {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: center;
    }
    .pulse-filter-divider {
        width: 1px;
        height: 28px;
        background-color: #2e2f38;
        margin: 0 6px;
    }
    @media (max-width: 768px) {
        .pulse-filter-divider { display: none; }
    }
    .pulse-filter-btn {
        background: #1c1d22 !important;
        color: #a1a1aa !important;
        border: 1px solid #2e2f38 !important;
        border-radius: 8px !important;
        padding: 9px 16px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        outline: none !important;
    }
    .pulse-filter-btn:hover {
        background: #25262e !important;
        color: #ffffff !important;
        border-color: #40424f !important;
    }
    .pulse-filter-btn.active {
        background: #ffffff !important;
        color: #121316 !important;
        border-color: #ffffff !important;
    }

    /* Адаптивная CSS-сетка: карточки никогда не сжимаются меньше 300px */
    .pulse-cards-grid {
        display: grid !important;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)) !important;
        gap: 20px !important;
        width: 100% !important;
    }

    /* Сама карточка занятия */
    .pulse-card {
        background: #18191e !important;
        border: 1px solid #2a2b36 !important;
        border-radius: 14px !important;
        padding: 24px !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        box-sizing: border-box !important;
        transition: transform 0.2s ease, border-color 0.2s ease !important;
    }
    .pulse-card:hover {
        transform: translateY(-4px);
        border-color: #e11d48 !important;
    }
    .pulse-card.pulse-hidden {
        display: none !important;
    }

    .pulse-card-header {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        margin-bottom: 12px !important;
    }
    .pulse-badge {
        font-size: 11px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        padding: 4px 10px !important;
        border-radius: 6px !important;
        letter-spacing: 0.5px !important;
        display: inline-block !important;
        line-height: 1.4 !important;
    }
    .pulse-badge-start {
        background: rgba(14, 165, 233, 0.15) !important;
        color: #38bdf8 !important;
        border: 1px solid rgba(14, 165, 233, 0.3) !important;
    }
    .pulse-badge-pro {
        background: rgba(245, 158, 11, 0.15) !important;
        color: #fbbf24 !important;
        border: 1px solid rgba(245, 158, 11, 0.3) !important;
    }
    .pulse-style-tag {
        font-size: 13px !important;
        color: #71717a !important;
        font-weight: 500 !important;
    }

    .pulse-card-title {
        color: #ffffff !important;
        font-size: 19px !important;
        font-weight: 700 !important;
        line-height: 1.3 !important;
        margin: 0 0 16px 0 !important;
        word-break: normal !important;
        hyphens: none !important;
    }

    .pulse-card-info {
        margin-bottom: 22px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 8px !important;
    }
    .pulse-info-row {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        color: #a1a1aa !important;
        font-size: 14px !important;
        line-height: 1.4 !important;
    }
    .pulse-icon {
        font-size: 14px;
    }

    /* Кнопка записи */
    .pulse-card-btn {
        display: block !important;
        width: 100% !important;
        text-align: center !important;
        background: #e11d48 !important;
        color: #ffffff !important;
        padding: 12px 16px !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        font-size: 14px !important;
        text-decoration: none !important;
        box-sizing: border-box !important;
        transition: background 0.2s ease !important;
        box-shadow: 0 4px 12px rgba(225, 29, 72, 0.25) !important;
    }
    .pulse-card-btn:hover {
        background: #be123c !important;
        color: #ffffff !important;
    }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var currentStyle = 'all';
        var currentLevel = 'all';

        var dirButtons = document.querySelectorAll('#filter-directions .pulse-filter-btn');
        var lvlButtons = document.querySelectorAll('#filter-levels .pulse-filter-btn');
        var cards = document.querySelectorAll('.pulse-card');

        function applyFilters() {
            cards.forEach(function(card) {
                var styleMatch = (currentStyle === 'all') || (card.getAttribute('data-style') === currentStyle);
                var levelMatch = (currentLevel === 'all') || (card.getAttribute('data-level') === currentLevel);

                if (styleMatch && levelMatch) {
                    card.classList.remove('pulse-hidden');
                } else {
                    card.classList.add('pulse-hidden');
                }
            });
        }

        dirButtons.forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                dirButtons.forEach(function(b) { b.classList.remove('active'); });
                this.classList.add('active');
                currentStyle = this.getAttribute('data-filter');
                applyFilters();
            });
        });

        lvlButtons.forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                lvlButtons.forEach(function(b) { b.classList.remove('active'); });
                this.classList.add('active');
                currentLevel = this.getAttribute('data-filter');
                applyFilters();
            });
        });
    });
    </script>
    <?php
    return ob_get_clean();
}
