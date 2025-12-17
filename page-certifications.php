<?php

/**
 * Template Name: Certifications
 */

?>

<?php get_header(); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />


<main class="min-h-screen bg-black text-white">

    <section>
        <div class="px-4 sm:px-8 md:px-12 lg:px-20 py-10 md:py-12 lg:py-16">
            <div class="text-center max-w-4xl mx-auto">
                <div class="text-[#F78D1E] !text-3xl  md:!text-5xl font-medium mb-8">Our Certifications</div>
                <div class="!text-white text-xl md:text-3xl font-medium">
                    “ With excellence Emerald’s luminary, Emerald crown of excellence is studded with numerous gems of certifications ranging from the highest standards like ISO and much more ”
                </div>
            </div>





            <div class="mt-10 lg:mt-14">

                <!-- <div class="max-w-4xl mx-auto">
                    <div x-data="{ tab: 0 }" class="grid grid-cols-1 lg:grid-cols-[240px_1fr] gap-8 custom-tabs-section">
                        <div class="flex lg:flex-col text-start mb-6 bg-[#191919] lg:rounded-2xl custom-tabs-section__links overflow-auto scrollbar-hide h-fit">
                            <button
                                :class="tab === 0 ? '!text-[#F78D1E]' : '!text-white'"

                                @click="tab = 0">ISO 9001</button>
                            <button
                                :class="tab === 1 ? '!text-[#F78D1E]' : '!text-white'"

                                @click="tab = 1">ISO 14001</button>
                            <button
                                :class="tab === 2 ? '!text-[#F78D1E]' : '!text-white'"

                                @click="tab = 2">ISO 45001</button>
                            
                        </div>

                        <div class="min-w-0">
                            <div x-cloak x-show="tab === 0" class="p-6 rounded-2xl border-1 border-[#636363] shadow">

                                <div class="swiper mySwiper">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <img src="<?php echo wp_get_upload_dir()['baseurl']; ?>/2025/09/1.jpg" alt="image 1">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="<?php echo wp_get_upload_dir()['baseurl']; ?>/2025/09/2.jpg" alt="image 1">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="<?php echo wp_get_upload_dir()['baseurl']; ?>/2025/09/3.jpg" alt="image 1">
                                        </div>

                                    </div>
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>

                            </div>
                            <div x-cloak x-show="tab === 1" class="p-6 rounded-2xl border-1 border-[#636363] shadow">
                                <div class="swiper mySwiper">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <img src="<?php echo wp_get_upload_dir()['baseurl']; ?>/2025/09/1.jpg" alt="image 1">
                                        </div>


                                    </div>
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>
                            </div>
                            <div x-cloak x-show="tab === 2" class="p-6 rounded-2xl border-1 border-[#636363] shadow">
                                <div class="swiper mySwiper">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <img src="<?php echo wp_get_upload_dir()['baseurl']; ?>/2025/09/1.jpg" alt="image 1">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="<?php echo wp_get_upload_dir()['baseurl']; ?>/2025/09/2.jpg" alt="image 1">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="<?php echo wp_get_upload_dir()['baseurl']; ?>/2025/09/3.jpg" alt="image 1">
                                        </div>

                                    </div>
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>
                            </div>
                    
                        </div>
                    </div>


                </div> -->

                <div class="max-w-4xl mx-auto">
    <?php if (have_rows('certifications')) : ?>
        <div 
            x-data="{ tab: 0 }" 
            class="grid grid-cols-1 lg:grid-cols-[240px_1fr] gap-8 custom-tabs-section"
        >
            <!-- Left Tabs -->
            <div class="flex lg:flex-col text-start bg-[#191919] border-1 border-[#636363] lg:rounded-2xl custom-tabs-section__links overflow-auto scrollbar-hide h-fit">
                <?php 
                $tab_index = 0;
                while (have_rows('certifications')) : the_row(); 
                    $cert_title = get_sub_field('cert_title');
                ?>
                    <button 
                        :class="tab === <?php echo $tab_index; ?> ? '!text-[#F78D1E]' : '!text-white'" 
                        @click="tab = <?php echo $tab_index; ?>"
                    >
                        <?php echo esc_html($cert_title); ?>
                    </button>
                <?php 
                    $tab_index++;
                endwhile; 
                ?>
            </div>

            <!-- Right Content -->
            <div class="min-w-0">
                <?php 
                $tab_index = 0;
                while (have_rows('certifications')) : the_row(); 
                ?>
                    <div 
                        x-cloak 
                        x-show="tab === <?php echo $tab_index; ?>" 
                        class="p-6 rounded-2xl border-1 border-[#636363] shadow"
                    >
                        <?php if (have_rows('cert_slides')) : ?>
                            <div class="swiper mySwiper">
                                <div class="swiper-wrapper">
                                    <?php while (have_rows('cert_slides')) : the_row(); 
                                        $slide_img = get_sub_field('slide_image');
                                        if ($slide_img): ?>
                                            <div class="swiper-slide">
                                                <img src="<?php echo esc_url($slide_img['url']); ?>" alt="<?php echo esc_attr($slide_img['alt']); ?>">
                                            </div>
                                        <?php endif; 
                                    endwhile; ?>
                                </div>
                                <div class="swiper-button-next"></div>
                                <div class="swiper-button-prev"></div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php 
                    $tab_index++;
                endwhile; 
                ?>
            </div>
        </div>
    <?php endif; ?>
</div>


            </div>

        </div>
    </section>



</main>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Initialize Swiper -->
<script>
    var swiper = new Swiper(".mySwiper", {
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
</script>

<?php get_footer(); ?>