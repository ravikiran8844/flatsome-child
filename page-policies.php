<?php

/**
 * Template Name: Policies
 */
get_header();
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
    .swiper-pagination-progressbar .swiper-pagination-progressbar-fill {
        background: #fff !important;
    }
</style>

<main class="bg-black text-white">
    <section>
        <div class="ps-4 sm:ps-8 md:ps-12 lg:ps-20 py-10 md:py-12 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-[400px_1fr] gap-8">
                <div class="max-lg:text-center lg:text-start my-auto pe-4 sm:pe-8">
                    <div class="text-[#F78D1E] !text-3xl md:!text-5xl font-medium mb-6">
                        <?php the_field('policies_heading'); ?>
                    </div>
                    <div class="!text-[#939393] text-lg lg:text-xl font-medium">
                        <?php the_field('policies_description'); ?>
                    </div>
                </div>

                <div class="min-w-0">
                    <div class="swiper policies-slider">
                        <div class="swiper-wrapper">
                            <?php if (have_rows('policies_slider')):
                                $popup_index = 1;
                                while (have_rows('policies_slider')):
                                    the_row();
                                    $policy_title = get_sub_field('policy_title');
                                    $policy_image = get_sub_field('policy_image');
                                    ?>
                                    <div class="swiper-slide max-w-sm">
                                        <button
                                            onclick="document.getElementById('policy_popup_<?php echo $popup_index; ?>').showModal()"
                                            class="block w-full">
                                            <div class="bg-[#262626] rounded-xl max-w-sm">
                                                <div class="p-4">
                                                    <?php if ($policy_image): ?>
                                                        <img class="max-h-[320px] w-full object-cover object-top"
                                                            src="<?php echo esc_url($policy_image['url']); ?>"
                                                            alt="<?php echo esc_attr($policy_title); ?>">
                                                    <?php endif; ?>
                                                </div>
                                                <div
                                                    class="bg-white text-black px-4 py-5 flex justify-between items-center gap-2 rounded-xl">
                                                    <div class="text-base font-medium uppercase">
                                                        <?php echo esc_html($policy_title); ?></div>
                                                    <div>
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3" viewBox="0 0 28 28"
                                                            fill="none">
                                                            <path d="M2 26L26 2M26 2H2M26 2V26" stroke="#101828"
                                                                stroke-width="3" stroke-linecap="round"
                                                                stroke-linejoin="round" />
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                        </button>

                                        <!-- Modal -->
                                        <dialog id="policy_popup_<?php echo $popup_index; ?>" class="modal">
                                            <div
                                                class="modal-box bg-[#151515] border-1 border-[#ABABAB] max-w-4xl min-h-3/4 p-2 sm:p-4 md:p-6">
                                                <form method="dialog" class="!mb-0">
                                                    <button
                                                        class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2 !mb-0 !me-0">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4" viewBox="0 0 18 19"
                                                            fill="none">
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M18 1.26816L10.2003 9.50062L18 17.7331L16.7985 19L9.00002 10.7688L1.20031 19L0 17.7331L7.7997 9.50062L0 1.26816L1.20031 0.00124494L9.00002 8.23246L16.7985 0L18 1.26816Z"
                                                                fill="#939393" />
                                                        </svg>
                                                    </button>
                                                </form>
                                                <div class="grid grid-cols-1 gap-5 lg:grid-cols-[1fr_2fr]">
                                                    <div
                                                        class="text-[#F78D1E] !text-xl md:!text-2xl font-medium lg:pt-5 max-lg:text-center uppercase">
                                                        <?php echo esc_html($policy_title); ?>
                                                    </div>
                                                    <div class="min-w-0 lg:pt-5">
                                                        <div class="swiper mySwiper">
                                                            <div class="swiper-wrapper">
                                                                <?php if (have_rows('policy_popup_slides')):
                                                                    while (have_rows('policy_popup_slides')):
                                                                        the_row();
                                                                        $popup_image = get_sub_field('popup_image');
                                                                        if ($popup_image):
                                                                            ?>
                                                                            <div class="swiper-slide">
                                                                                <img src="<?php echo esc_url($popup_image['url']); ?>"
                                                                                    alt="">
                                                                            </div>
                                                                        <?php endif;
                                                                    endwhile;
                                                                endif; ?>
                                                            </div>
                                                            <div class="swiper-button-next"></div>
                                                            <div class="swiper-button-prev"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </dialog>
                                    </div>
                                    <?php $popup_index++;
                                endwhile;
                            endif; ?>
                        </div>






                    </div>

                    <div class="relative mt-6 max-w-[calc(100%-2rem)] mx-auto">
                        <div class="swiper-pagination !bg-[#5A5A5A] !h-0.25 rounded-xl"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    // Outer slider
    var swiper = new Swiper(".policies-slider", {
        slidesPerView: "auto",
        // spaceBetween: 20,
        pagination: {
            el: ".swiper-pagination",
            type: "progressbar",
        },
    });

    // Inner (popup) sliders
    document.querySelectorAll('.mySwiper').forEach((el) => {
        new Swiper(el, {
            nested: true,
            navigation: {
                nextEl: el.querySelector('.swiper-button-next'),
                prevEl: el.querySelector('.swiper-button-prev'),
            },
        });
    });
</script>

<?php get_footer(); ?>