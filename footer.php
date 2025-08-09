<?php wp_footer(); ?>

<div id="description" class="white-popup mfp-hide">
    Мы — открытая площадка для любителей живого юмора. Здесь начинающие комики пробуют себя на сцене, а опытные
    стендаперы оттачивают материал. Каждую неделю — новые выступления, эксперименты с форматами и откровенные монологи
    "в зал".
</div>

<section id="reviews">
    <div class="container">
        <div class="box-title">
            <h2 class="why-we__title">Анекдоты резидентов клуба</h2>
        </div>

        <div class="row">
            <div class="col">
                <?php echo do_shortcode('[review-list]') ?>
            </div>
        </div>
    </div>
</section>

</body>

</html>