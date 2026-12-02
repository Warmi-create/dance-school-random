<?php
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('dance-style', get_stylesheet_uri());
});

function pulse_schedule_shortcode() {
    ob_start();
    ?>
    <div id="schedule-block" style="padding: 40px 0; max-width: 1000px; margin: 0 auto;">
        <h2 style="text-align: center; font-size: 28px; margin-bottom: 24px;">Расписание занятий</h2>
        
        <!-- Спокойные кнопки фильтрации -->
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-bottom: 30px;">
            <button class="f-style-btn active" data-style="all">Все направления</button>
            <button class="f-style-btn" data-style="heels">High Heels</button>
            <button class="f-style-btn" data-style="hiphop">Hip-Hop</button>
            <button class="f-style-btn" data-style="contemp">Contemporary</button>
            
            <div style="width: 1px; height: 32px; background: #333; margin: 0 8px;"></div>
            
            <button class="f-level-btn active" data-level="all">Все уровни</button>
            <button class="f-level-btn" data-level="start">Начинающие</button>
            <button class="f-level-btn" data-level="pro">Продвинутые</button>
        </div>

        <!-- Сетка карточек -->
        <div id="cards-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
            
            <div class="dance-card" data-style="heels" data-level="start">
                <span class="tag tag-start">Начинающие</span>
                <h3 style="margin: 12px 0 8px 0; font-size: 20px;">High Heels Start</h3>
                <p style="margin: 4px 0;">🗓 Пн / Ср в 19:00</p>
                <p style="margin: 4px 0 16px 0;">💃 Педагог: Анна Соколова</p>
                <a href="#booking" class="pulse-btn" style="text-align:center;">Записаться</a>
            </div>

            <div class="dance-card" data-style="hiphop" data-level="start">
                <span class="tag tag-start">Начинающие</span>
                <h3 style="margin: 12px 0 8px 0; font-size: 20px;">Hip-Hop Basic</h3>
                <p style="margin: 4px 0;">🗓 Вт / Чт в 18:30</p>
                <p style="margin: 4px 0 16px 0;">🧢 Педагог: Максим Волков</p>
                <a href="#booking" class="pulse-btn" style="text-align:center;">Записаться</a>
            </div>

            <div class="dance-card" data-style="contemp" data-level="start">
                <span class="tag tag-start">Начинающие</span>
                <h3 style="margin: 12px 0 8px 0; font-size: 20px;">Contemporary База</h3>
                <p style="margin: 4px 0;">🗓 Вс в 12:00</p>
                <p style="margin: 4px 0 16px 0;">🩰 Педагог: Ольга Гурулёва</p>
                <a href="#booking" class="pulse-btn" style="text-align:center;">Записаться</a>
            </div>

            <div class="dance-card" data-style="heels" data-level="pro">
                <span class="tag tag-pro">Продвинутые</span>
                <h3 style="margin: 12px 0 8px 0; font-size: 20px;">High Heels Pro</h3>
                <p style="margin: 4px 0;">🗓 Пт в 20:00, Вс 18:00</p>
                <p style="margin: 4px 0 16px 0;">💃 Педагог: Анна Соколова</p>
                <a href="#booking" class="pulse-btn" style="text-align:center;">Записаться</a>
            </div>

            <div class="dance-card" data-style="hiphop" data-level="pro">
                <span class="tag tag-pro">Продвинутые</span>
                <h3 style="margin: 12px 0 8px 0; font-size: 20px;">Hip-Hop Pro Intensive</h3>
                <p style="margin: 4px 0;">🗓 Сб в 15:00</p>
                <p style="margin: 4px 0 16px 0;">🧢 Педагог: Максим Волков</p>
                <a href="#booking" class="pulse-btn" style="text-align:center;">Записаться</a>
            </div>

            <div class="dance-card" data-style="contemp" data-level="pro">
                <span class="tag tag-pro">Продвинутые</span>
                <h3 style="margin: 12px 0 8px 0; font-size: 20px;">Contemporary Pro Lab</h3>
                <p style="margin: 4px 0;">🗓 Ср в 20:30, Сб 17:00</p>
                <p style="margin: 4px 0 16px 0;">🩰 Педагог: Ольга Гурулёва</p>
                <a href="#booking" class="pulse-btn" style="text-align:center;">Записаться</a>
            </div>

        </div>
    </div>

    <style>
        .f-style-btn, .f-level-btn {
            background: #22232a;
            color: #a1a1aa;
            border: 1px solid #33343f;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .f-style-btn.active, .f-level-btn.active {
            background: #ffffff;
            color: #121316;
            border-color: #ffffff;
            font-weight: 600;
        }
        .tag {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }
        .tag-start { background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3); }
        .tag-pro { background: rgba(251, 146, 60, 0.15); color: #fb923c; border: 1px solid rgba(251, 146, 60, 0.3); }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        let selectedStyle = 'all';
        let selectedLevel = 'all';
        const cards = document.querySelectorAll('.dance-card');

        function doFilter() {
            cards.forEach(card => {
                const s = card.getAttribute('data-style');
                const l = card.getAttribute('data-level');
                const matchS = (selectedStyle === 'all' || selectedStyle === s);
                const matchL = (selectedLevel === 'all' || selectedLevel === l);
                card.style.display = (matchS && matchL) ? 'flex' : 'none';
            });
        }

        document.querySelectorAll('.f-style-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.f-style-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                selectedStyle = this.getAttribute('data-style');
                doFilter();
            });
        });

        document.querySelectorAll('.f-level-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.f-level-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                selectedLevel = this.getAttribute('data-level');
                doFilter();
            });
        });
    });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('pulse_schedule', 'pulse_schedule_shortcode');
