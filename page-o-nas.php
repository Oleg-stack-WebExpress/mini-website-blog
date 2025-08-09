<?php get_header(); ?>
<div class="container">
    <div class="d-flex align-items-center gap-3">
        <img src="<?= get_assets_dir('images/orig.jpeg'); ?>" alt="logo" style="height: 40px;">
        <h4 class="m-0">...рассказываем кто мы</h4>
    </div>
    <div class="d-flex text-align-center">
        <a class="test-popup-link image-o-nas" href="<?= get_assets_dir('images/StClub.jpg'); ?>"><img
                src="<?= get_assets_dir('images/StClub.jpg'); ?>" alt='StClub'></a>
        <a href="#description" class="open-popup-link o-nas ">Описание</a>
    </div>
    <p><b>Программа стендап-клуба</b>
        </br>Пн, 15 янв
        </br>Открытый микрофон (20:00)

        </br> Ср, 17 янв
        </br> Тематический вечер (19:30)

        </br> Пт, 19 янв
        </br>Импровизационный баттл (21:00)

        </br> Вс, 21 янв
        </br> Закрытый показ (18:00)

        </br> Место: ул. Смеха, 24
        </br> Вход: 500 ₽</p>
</div>

<?php get_footer(); ?>