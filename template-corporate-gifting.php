<?php

/**
 * Template Name: Corporate Gifting
 */

?>

<?php get_header(); ?>
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/lib/infinite-marquee/infinite-marquee.min.css">

<style>
    .collection-grid img {
        height: 100%;
        object-fit: cover;
        width: 100%;
        border-radius: 20px;
    }
</style>
<main class="min-h-screen bg-black text-white">

    <section class="relative bg-cover bg-bottom" style="background-image: url(<?php echo esc_url(site_url('/wp-content/uploads/2025/11/section-1-bg.webp')); ?>);">

        <div class="px-4 sm:px-8 md:px-12 lg:px-20 py-10 md:py-12 lg:py-16 h-full w-full">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 h-full">
                <div class="m-auto max-lg:text-center">
                    <div class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl font-bold text-white mb-2">
                        <div>Customized Solutions</div>
                        <div>from the House of <span class="text-[#F78D1E]">Emerald</span></div>
                    </div>

                    <div>
                        <div class="text-lg"><span class="text-[#C6C6C6]">A perfect</span> corporate rewards for every occasion</div>

                        <div class="max-lg:hidden mt-6 lg:flex gap-4 flex-wrap items-center max-lg:justify-center lg:justify-start">
                            <button onclick="quote_modal.showModal()" class="px-4 py-2 !text-black !bg-[#F78D1E] !m-0 !rounded-full font-medium">Explore Products</button>
                            <button onclick="quote_modal.showModal()" class="px-4 py-2 !text-white !bg-transparent !m-0 !border !border-white !rounded-full font-medium">Request a Quote</button>
                        </div>
                    </div>
                </div>
                <div class="m-auto px-8 max-w-md">
                    <img loading="eager" height="553" width="383" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/11/section-1-image.webp')); ?>" alt="">
                </div>
                <div class="lg:hidden">
                    <div>
                        <div class="text-lg text-center">
                            <div class="text-[#C6C6C6]">A perfect</div>
                            <div> corporate rewards for every occasion</div>
                        </div>

                        <div class="mt-6 flex gap-4 flex-wrap items-center max-lg:justify-center lg:justify-start">
                            <button onclick="quote_modal.showModal()" class="px-4 py-2 !text-black !bg-[#F78D1E] !rounded-full font-medium !m-0">Explore Products</button>
                            <button onclick="quote_modal.showModal()" class="px-4 py-2 !text-white !bg-transparent border !border-white !m-0 !rounded-full font-medium">Request a Quote</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>


    <dialog id="quote_modal" class="modal">
        <div class="modal-box bg-[#151515] border border-[#ABABAB] rounded-3xl p-0 w-[95vw] mx-auto max-lg:max-w-md lg:max-w-5xl">
            <form method="dialog" class="!m-0">
                <button class="btn btn-sm btn-circle btn-ghost flex items-center justify-center !p-0 !m-0 absolute right-2 top-1">
                    <svg class="size-3" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 1.10327L22.7902 22.8934" stroke="#84858F" stroke-width="1.99657" stroke-linecap="round" />
                        <path d="M1 22.7885L22.7902 0.99829" stroke="#84858F" stroke-width="1.99657" stroke-linecap="round" />
                    </svg>
                </button>
            </form>
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <div class="lg:hidden">
                    <div class="grid grid-cols-1 gap-4 place-items-center text-center pt-8">
                        <div>
                            <svg width="99" height="77" viewBox="0 0 99 77" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M52.7037 27.1715C52.1768 28.5395 51.4449 29.8176 50.5335 30.9613C51.1014 31.5632 51.725 32.1088 52.3959 32.5908C52.7724 32.8441 53.1636 33.0744 53.5673 33.2806C55.7687 34.3449 58.2262 34.75 60.6487 34.4478C60.2534 33.208 59.6235 32.0574 58.7938 31.0598C57.2177 29.1577 55.0861 27.8074 52.7037 27.2019M30.1756 10.2315C30.4685 10.0193 30.7763 9.82223 31.0842 9.63274C32.7702 8.61612 34.64 7.94905 36.5844 7.67055C38.5289 7.39204 40.5088 7.5077 42.4084 8.01074C45.2371 8.79136 47.7788 10.3875 49.7225 12.6039C50.1351 12.2651 50.5691 11.9537 51.0216 11.6716C53.0663 10.3721 55.4567 9.73719 57.8702 9.85254C59.4744 9.96547 61.025 10.4825 62.3801 11.3564C63.7353 12.2303 64.8517 13.4332 65.6274 14.855C66.6987 16.7908 67.0325 19.0549 66.5661 21.2217C66.3662 22.1029 65.9793 22.9298 65.4323 23.6456C64.8852 24.3613 64.1908 24.9489 63.3971 25.3676C61.9507 26.1014 60.285 26.2636 58.7263 25.8224C57.9575 25.6337 57.2539 25.238 56.6905 24.6773C56.1271 24.1167 55.7251 23.4122 55.5273 22.639C55.3525 21.991 55.3514 21.3077 55.5243 20.6591C55.6971 20.0105 56.0377 19.4199 56.511 18.9479C56.919 18.5969 57.4091 18.3569 57.9348 18.2508C58.4605 18.1447 59.0044 18.1759 59.5147 18.3415L60.2657 18.5461L59.8602 20.062L59.1092 19.8574C58.844 19.7576 58.5575 19.7295 58.2782 19.7761C57.999 19.8226 57.7366 19.9421 57.5173 20.1227C57.2421 20.4139 57.0485 20.7737 56.9561 21.1652C56.8638 21.5567 56.876 21.9659 56.9916 22.351C57.1252 22.8587 57.3938 23.3199 57.7684 23.6846C58.143 24.0493 58.6092 24.3037 59.1168 24.4202C60.308 24.7601 61.5819 24.6412 62.6912 24.0867C63.2896 23.7671 63.8122 23.3204 64.2231 22.7774C64.6341 22.2344 64.9236 21.608 65.0717 20.9412C65.4562 19.1339 65.1732 17.247 64.2757 15.6356C63.6351 14.431 62.7043 13.4087 61.569 12.6629C60.4338 11.9171 59.1307 11.4719 57.7801 11.3684C55.6798 11.2675 53.5992 11.8177 51.8176 12.945C51.423 13.1935 51.0443 13.4669 50.6837 13.7635C52.7401 16.4143 53.7824 19.7236 53.6199 23.0862C53.5602 23.9732 53.4118 24.8519 53.1768 25.7087C55.8212 26.4099 58.1835 27.9253 59.9353 30.0441C60.9324 31.2593 61.678 32.6639 62.128 34.1749C64.7214 33.6494 67.1066 32.3719 68.9916 30.4989C70.2341 29.2372 71.2147 27.738 71.8762 26.089C72.5377 24.4401 72.8666 22.6746 72.8439 20.8958C72.7238 14.9611 68.894 9.4281 64.148 6.16894C56.9991 1.27263 48.4609 0.408575 40.3283 3.13717C37.7 4.0467 32.2932 7.57871 30.1681 10.2012L30.1756 10.2315ZM51.69 25.3904C51.9095 24.598 52.0503 23.7855 52.1105 22.965C52.1405 22.5107 52.1405 22.0549 52.1105 21.6007C51.9203 19.1453 51.0368 16.7964 49.5648 14.8322C48.7026 15.8 48.0299 16.9239 47.5823 18.1444C46.7415 20.474 46.6469 23.0112 47.312 25.398C48.76 25.169 50.2345 25.169 51.6825 25.398L51.69 25.3904ZM49.5198 29.794C50.1987 28.8958 50.7591 27.9124 51.1868 26.8684C50.0775 26.7243 48.9545 26.7243 47.8452 26.8684C48.2698 27.9163 48.8303 28.9027 49.5123 29.8016L49.5198 29.794ZM35.7626 17.7124C34.0144 18.2774 32.5317 19.4692 31.5949 21.0625C30.8939 22.2288 30.4943 23.554 30.4326 24.9167C30.371 26.2794 30.6492 27.6358 31.2419 28.8618C32.204 30.747 33.7129 32.2912 35.5673 33.2881C35.9747 33.5104 36.3962 33.7053 36.8289 33.8718C38.0792 30.7476 40.4006 28.1813 43.3696 26.641C44.1517 26.2541 44.969 25.9444 45.8101 25.7163C45.0821 23.0466 45.1976 20.2141 46.1405 17.6139C46.6888 16.1364 47.5265 14.7856 48.6036 13.6423C46.8673 11.6399 44.5926 10.1892 42.0554 9.46599C40.351 9.01515 38.5747 8.91163 36.8302 9.1615C35.0857 9.41136 33.4081 10.0096 31.8952 10.9212C26.864 13.9985 24.0329 20.1151 23.6349 25.8906C23.0041 34.5842 26.5335 42.482 32.9541 48.212C35.0417 50.0766 40.8164 53.0477 44.0905 53.5783C43.7601 53.4267 43.4372 53.2675 43.1218 53.0932C41.4051 52.1271 39.8965 50.8251 38.6845 49.2634C37.4724 47.7016 36.5812 45.9115 36.063 43.9979C35.3227 41.1357 35.4218 38.1182 36.3483 35.3118C33.5596 34.2689 31.2532 32.2192 29.8752 29.5591C29.1712 28.1005 28.8408 26.4871 28.9142 24.8664C28.9877 23.2456 29.4627 21.6694 30.2957 20.2818C31.4164 18.3624 33.196 16.9249 35.297 16.242C36.1535 15.9769 37.0567 15.9019 37.9446 16.0223C38.8325 16.1426 39.6841 16.4555 40.4409 16.9393C41.791 17.8392 42.7602 19.2147 43.1593 20.7972C43.3823 21.5602 43.3975 22.3697 43.2032 23.1406C43.009 23.9116 42.6125 24.6154 42.0554 25.1782C41.5821 25.6644 40.9886 26.0142 40.3365 26.1914C39.6843 26.3686 38.9971 26.3668 38.3458 26.1862C37.837 26.0067 37.3829 25.6974 37.0277 25.2883C36.6724 24.8792 36.428 24.3843 36.3183 23.8517L36.1305 23.0938L37.6324 22.7073L37.8277 23.4652C37.8759 23.746 37.9953 24.0094 38.1743 24.2299C38.3532 24.4504 38.5856 24.6204 38.8489 24.7234C39.2368 24.8145 39.6414 24.8023 40.0232 24.6881C40.4049 24.5738 40.7507 24.3613 41.0267 24.0716C41.3941 23.6994 41.6541 23.2331 41.7785 22.7229C41.9029 22.2128 41.887 21.678 41.7325 21.1762C41.4334 19.9513 40.688 18.8851 39.6449 18.1899C39.071 17.8304 38.4264 17.6014 37.7559 17.519C37.0854 17.4365 36.4052 17.5025 35.7626 17.7124ZM48.491 30.984C47.5787 29.8396 46.8444 28.5618 46.3133 27.1943C45.5375 27.4017 44.7831 27.6834 44.0604 28.0356C43.6545 28.2365 43.2608 28.4618 42.8815 28.7102C40.8568 30.0951 39.2673 32.0361 38.3007 34.3038C39.5604 34.5792 40.8611 34.6049 42.1305 34.3796C44.5528 33.9542 46.7794 32.7655 48.491 30.984ZM47.6875 44.9377C49.0416 46.1842 50.8035 46.8832 52.6362 46.9008C53.9873 46.9322 55.3247 46.6203 56.5253 45.9939C57.7259 45.3675 58.7513 44.4465 59.5072 43.3157C60.6487 41.5338 61.2202 39.4409 61.1443 37.3204C61.1297 36.853 61.0846 36.3871 61.0091 35.9258C57.7053 36.3957 54.3443 35.6505 51.5398 33.8263C50.8098 33.3297 50.1306 32.761 49.5123 32.1285C47.5913 34.1134 45.1011 35.439 42.3934 35.9182C40.8531 36.1882 39.2747 36.1418 37.7526 35.7818C36.913 38.3098 36.8165 41.0291 37.4747 43.6113C37.9416 45.3264 38.7417 46.9306 39.8285 48.3307C40.9152 49.7308 42.267 50.8988 43.8051 51.7668C48.9566 54.5712 55.6249 54.0179 60.8289 51.5394C68.6011 47.7497 73.5948 40.7084 75.322 32.227C75.8777 29.4681 75.5398 22.9422 74.3608 19.8119C74.3608 20.1757 74.4134 20.5699 74.4209 20.9034C74.4513 22.8851 74.0897 24.853 73.3573 26.692C72.6249 28.531 71.5364 30.204 70.1555 31.6131C68.0658 33.6932 65.4236 35.1175 62.5485 35.7136C62.6393 36.2421 62.692 36.7766 62.7062 37.3128C62.7891 39.7508 62.1285 42.1556 60.8139 44.2025C59.9164 45.5494 58.6977 46.6468 57.27 47.3938C55.8423 48.1408 54.2514 48.5134 52.6437 48.4773C50.4353 48.4507 48.3135 47.6065 46.6812 46.105C46.0252 45.4897 45.5095 44.738 45.1698 43.9017C44.8301 43.0654 44.6745 42.1647 44.7138 41.2617C44.8071 39.632 45.5008 38.0964 46.6587 36.9566C47.2045 36.3799 47.8946 35.9627 48.656 35.7493C49.4174 35.5358 50.2218 35.5339 50.9841 35.7439C51.6394 35.9147 52.2376 36.2592 52.7168 36.7415C53.196 37.2239 53.5389 37.8267 53.71 38.4876C53.8082 39.0213 53.7686 39.5715 53.595 40.0853C53.4214 40.599 53.1196 41.059 52.7188 41.4209L52.1781 41.959L51.0667 40.8145L51.6149 40.2688C51.8303 40.0866 51.9954 39.8513 52.0941 39.5856C52.1928 39.32 52.2217 39.0332 52.1781 38.7529C52.0648 38.3673 51.8522 38.0189 51.562 37.7432C51.2717 37.4676 50.9143 37.2746 50.526 37.184C50.0233 37.0463 49.4927 37.0505 48.9922 37.1962C48.4917 37.3419 48.0404 37.6234 47.6875 38.0101C46.802 38.879 46.2669 40.0482 46.1856 41.292C46.1589 41.9733 46.2794 42.6523 46.5388 43.2818C46.7981 43.9113 47.1901 44.4764 47.6875 44.9377ZM21.9453 27.9143C21.9729 33.6632 23.7502 39.2646 27.0367 43.96C27.9399 45.2738 28.9659 46.4972 30.1005 47.6133C30.4534 47.9316 30.7839 48.3712 31.3921 48.879C31.5874 49.0458 31.6625 49.0609 31.8577 49.2277C35.3203 52.204 39.4709 54.2504 43.9253 55.1775C47.2369 55.9355 49.1818 55.7763 52.471 55.6247C55.2916 55.2751 58.0466 54.5117 60.6487 53.3585C62.1927 52.7012 63.6608 51.8752 65.0266 50.8952L69.1718 47.4086L69.5623 46.9766L70.3808 46.0671L71.4697 44.7179C73.1005 42.5665 74.397 40.1768 75.3145 37.6312C75.9338 35.9372 76.3963 34.189 76.6962 32.4089C77.0412 30.3822 77.1445 28.3211 77.0041 26.2696C76.7612 22.0589 75.5805 17.9577 73.5498 14.2714L72.2431 12.1264C72.0028 11.7853 71.7851 11.4518 71.4922 11.0956C71.1993 10.7393 71.0416 10.5044 70.7413 10.1633L69.9453 9.22345C68.5944 7.7358 67.1002 6.38759 65.4847 5.19877L64.4709 4.50147C63.7984 4.0439 63.1014 3.62388 62.3833 3.24328C61.9853 3.03864 61.7 2.90979 61.2945 2.70514C59.3583 1.72772 57.3031 1.01163 55.1818 0.575323C49.3369 -0.633194 43.2623 0.0731342 37.8427 2.59145C36.3541 3.30343 34.9274 4.14009 33.5773 5.09266C33.2019 5.35036 32.939 5.5929 32.5936 5.85061C31.3406 6.81347 30.1859 7.90019 29.1468 9.0946C28.8765 9.39778 28.6212 9.6479 28.3959 9.95866C26.3544 12.4652 24.7473 15.302 23.6424 18.3491C23.4998 18.7811 23.3571 19.1525 23.2444 19.5618C22.6958 21.3189 22.321 23.1266 22.1255 24.9583L22.0129 27.2322C22.0129 27.3762 22.0129 27.4368 22.0129 27.5278C21.9724 27.6528 21.9497 27.7829 21.9453 27.9143Z" fill="#F78D1E" />
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M94.1607 75.1494H91.9079V66.7362C94.003 66.7362 95.3922 66.4633 96.6764 67.8504C98.1782 69.4724 98.0731 75.1494 94.1307 75.1494M90.5938 76.4C93.8753 76.4 97.0743 76.9533 98.4936 73.5577C99.3572 71.5037 99.0418 68.0398 97.3146 66.6377C95.5875 65.2355 93.1695 65.4932 90.5938 65.4932V76.4Z" fill="#F78D1E" />
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M49.7967 70.1998H48.9482V66.6526L50.052 66.6981C51.5539 66.8345 51.7116 67.3424 51.7116 68.7673C51.7116 69.8511 50.833 70.1998 49.7967 70.1998ZM47.6641 76.3998H48.9557V71.2458C49.3462 71.3291 49.4137 71.5035 50.0971 72.4281C50.4275 72.8753 50.6978 73.2695 51.0283 73.7091C51.7045 74.5567 52.3289 75.4452 52.8981 76.3694H54.5952C53.8443 75.2174 51.0883 71.8218 50.7729 71.2382C51.1191 71.224 51.4588 71.1394 51.7717 70.9893C52.0845 70.8392 52.3641 70.6267 52.5935 70.3647C52.8229 70.1027 52.9974 69.7966 53.1065 69.4648C53.2157 69.1329 53.2572 68.7822 53.2285 68.4338C53.2285 65.1519 49.992 65.4627 47.6641 65.4627V76.3998Z" fill="#F78D1E" />
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M63.7566 72.0035L65.4012 68.3199L67.0458 72.0035H63.7566ZM68.8555 76.4147H70.3574L65.4012 65.5458L60.4375 76.3996H61.9394L63.1484 73.4436H67.654L68.8555 76.4147Z" fill="#F78D1E" />
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M77.5742 65.4929H79.0611V74.8535H82.5454V76.3846H79.0611V76.3997H77.5742V65.4929Z" fill="#F78D1E" />
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M34.6822 65.5458V65.561H38.7973V67.0845H34.6822V69.5478H38.7973V71.0712H34.6822V74.9064H38.7973V76.4375H34.6822V76.4451H33.1953V65.5458H34.6822Z" fill="#F78D1E" />
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M19.023 73.6707L23.3334 65.2955L24.7377 76.316L23.2583 76.4979L22.5374 69.3808L19.023 76.2781L15.824 69.4945L15.0731 76.4448L13.5938 76.2629L14.998 65.25L19.023 73.6707Z" fill="#F78D1E" />
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M1.49437 65.5458V65.561H5.602V67.0845H1.49437V69.5478H5.602V71.0712H1.49437V74.9064H5.602V76.4375H1.49437V76.4451H0V65.5458H1.49437Z" fill="#F78D1E" />
                            </svg>

                        </div>

                        <div class="text-white text-2xl font-medium">Corporate Momentos for <br>
                            Every Occasion</div>
                    </div>
                </div>
                <div class="max-lg:hidden lg:block">
                    <img loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/11/Group-25923.png')); ?>" alt="banner">
                </div>
                <div class="p-6 md:p-10 lg:p-12 my-auto">
                    <form id="quoteForm" class="space-y-6">
                        <!-- Full Name -->
                        <div>
                            <label class="!text-white text-base font-normal block mb-2">Full Name
                                <span class="text-[#FD4141]">*</span>
                            </label>
                            <input type="text" id="fullName"
                                class="border !border-[#FFFFFF33] !bg-transparent !text-white !rounded-lg input w-full !h-12 px-3"
                                placeholder="Enter your full name">
                            <p id="error-fullName" class="hidden text-red-400 text-sm mt-1"></p>
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label class="!text-white text-base font-normal block mb-2">Phone Number
                                <span class="text-[#FD4141]">*</span>
                            </label>
                            <input type="text" id="phoneNumber"
                                class="border !border-[#FFFFFF33] !bg-transparent !text-white !rounded-lg input w-full !h-12 px-3"
                                placeholder="Enter your phone number" maxlength="10">
                            <p id="error-phoneNumber" class="hidden text-red-400 text-sm mt-1"></p>
                        </div>

                        <!-- Company Name -->
                        <div>
                            <label class="!text-white text-base font-normal block mb-2">Company Name
                                <span class="text-[#FD4141]">*</span>
                            </label>
                            <input type="text" id="companyName"
                                class="border !border-[#FFFFFF33] !bg-transparent !text-white !rounded-lg input w-full !h-12 px-3"
                                placeholder="Enter your company name">
                            <p id="error-companyName" class="hidden text-red-400 text-sm mt-1"></p>
                        </div>

                        <div id="formMessage" class="hidden text-sm mt-2"></div>

                        <div class="mt-8">
                            <button type="submit" id="submitBtn"
                                class="btn !bg-[#F78D1E] !font-semibold text-center !text-black !rounded-lg !mb-0 max-lg:w-full px-6 py-3">
                                Submit
                            </button>
                        </div>
                    </form>
                </div>

                <script>
                    const form = document.getElementById("quoteForm");
                    const formMessage = document.getElementById("formMessage");
                    const submitBtn = document.getElementById("submitBtn");
                    const fields = ["fullName", "phoneNumber", "companyName"];

                    function showError(field, msg) {
                        const errorDiv = document.getElementById("error-" + field);
                        if (errorDiv) {
                            errorDiv.textContent = msg;
                            errorDiv.classList.remove("hidden");
                        }
                    }

                    function hideError(field) {
                        const errorDiv = document.getElementById("error-" + field);
                        if (errorDiv) errorDiv.classList.add("hidden");
                    }

                    fields.forEach(id => {
                        document.getElementById(id).addEventListener("input", () => hideError(id));
                    });

                    const phoneInput = document.getElementById("phoneNumber");
                    phoneInput.addEventListener("input", function() {
                        this.value = this.value.replace(/\D/g, "");
                        if (this.value.length > 10) this.value = this.value.slice(0, 10);
                        hideError("phoneNumber");
                    });

                    function showFormMessage(message, success = true) {
                        formMessage.textContent = message;
                        formMessage.classList.remove("hidden");
                        formMessage.className = success ?
                            "text-green-400 text-sm mt-2" :
                            "text-red-400 text-sm mt-2";
                    }

                    form.addEventListener("submit", async (e) => {
                        e.preventDefault();
                        let valid = true;

                        const fullName = document.getElementById("fullName");
                        const phoneNumber = document.getElementById("phoneNumber");
                        const companyName = document.getElementById("companyName");

                        if (!fullName.value.trim()) {
                            showError("fullName", "Full name is required");
                            valid = false;
                        }
                        if (!phoneNumber.value.trim()) {
                            showError("phoneNumber", "Phone number is required");
                            valid = false;
                        } else if (phoneNumber.value.length !== 10) {
                            showError("phoneNumber", "Phone number must be 10 digits");
                            valid = false;
                        }
                        if (!companyName.value.trim()) {
                            showError("companyName", "Company name is required");
                            valid = false;
                        }

                        if (!valid) return;

                        // Disable button while submitting
                        submitBtn.disabled = true;
                        submitBtn.textContent = "Submitting…";
                        submitBtn.classList.add("opacity-70", "cursor-not-allowed");

                        const data = {
                            fullName: fullName.value.trim(),
                            phoneNumber: phoneNumber.value.trim(),
                            companyName: companyName.value.trim(),
                        };

                        try {
                            const res = await fetch("https://jewelone.in/api/ejindia/quote", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json"
                                },
                                body: JSON.stringify(data),
                            });

                            if (!res.ok) throw new Error("Network error");

                            const result = await res.json();
                            if (result.success) {
                                showFormMessage("Quote request submitted successfully!", true);
                                form.reset();
                            } else {
                                showFormMessage("Submission failed. Please try again.", false);
                            }
                        } catch (err) {
                            console.error(err);
                            showFormMessage("Server error. Please try again later.", false);
                        } finally {
                            // Re-enable button after completion
                            submitBtn.disabled = false;
                            submitBtn.textContent = "Submit";
                            submitBtn.classList.remove("opacity-70", "cursor-not-allowed");
                        }
                    });
                </script>


            </div>
        </div>
    </dialog>

    <section>
        <div class="px-4 sm:px-8 md:px-12 lg:px-20 py-10 md:py-12 lg:py-16">
            <div class="text-center max-w-2xl mx-auto">
                <div class="text-[#F78D1E] !text-3xl  md:!text-4xl font-medium mb-4">Corporate Momentos for Every Occasion</div>
                <div class="!text-[#939393] text-lg">Thoughtfully curated hampers to make every celebration special</div>
            </div>


            <div class="max-w-7xl mx-auto">
                <!-- desktop view -->
                <div class="max-lg:hidden lg:block">
                    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-5 gap-3 mt-10 collection-grid">
                        <div>
                            <button onclick="quote_modal.showModal()" class="!m-0 !p-0">
                                <img loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/mural.png')); ?>" alt="">
                            </button>
                        </div>
                        <div class="grid grid-cols-1 gap-3">
                            <div>
                                <button onclick="quote_modal.showModal()" class="!m-0 !p-0">
                                    <img loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/festives-boxes.png')); ?>" alt="">
                                </button>
                            </div>
                            <div>
                                <button onclick="quote_modal.showModal()" class="!m-0 !p-0">
                                    <img loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/featherlite-idols.png')); ?>" alt="">
                                </button>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-3">
                            <div>
                                <button onclick="quote_modal.showModal()" class="!m-0 !p-0">
                                    <img loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/silverware.png')); ?>" alt="">
                                </button>
                            </div>
                            <div>
                                <button onclick="quote_modal.showModal()" class="!m-0 !p-0">
                                    <img loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/coins.png')); ?>" alt="">
                                </button>
                            </div>
                        </div>
                        <div>
                            <button onclick="quote_modal.showModal()" class="!m-0 !p-0">
                                <img loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/solid-idols.png')); ?>" alt="">
                            </button>
                        </div>
                        <div class="grid grid-cols-1 gap-3">
                            <div>
                                <button onclick="quote_modal.showModal()" class="!m-0 !p-0">
                                    <img loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/ef-idols.png')); ?>" alt="">
                                </button>
                            </div>
                            <div>
                                <button onclick="quote_modal.showModal()" class="!m-0 !p-0">
                                    <img loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/pooja-supplies.png')); ?>" alt="">
                                </button>
                            </div>
                        </div>



                    </div>
                </div>

                <!-- mobile view -->
                <div class="lg:hidden">
                    <div class="grid grid-cols-1 gap-6 mt-10 max-w-md mx-auto" x-data="{ visible: false }">
                        <div>
                            <button onclick="quote_modal.showModal()" class="!m-0 !p-0">
                                <img loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/10/mural-mobile.png')); ?>" alt="">
                            </button>
                        </div>
                        <div>
                            <button onclick="quote_modal.showModal()" class="!m-0 !p-0">
                                <img loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/10/featherlite-idols-mobile.png')); ?>" alt="">
                            </button>
                        </div>
                        <div>
                            <button onclick="quote_modal.showModal()" class="!m-0 !p-0">
                                <img loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/10/silverware-mobile.png')); ?>" alt="">
                            </button>
                        </div>

                        <div x-show="!visible" x-cloak>
                            <button @click="visible = true" class="!m-0 !p-0 btn btn-ghost text-white !text-lg !font-medium flex items-center justify-center gap-1 w-full"><span>View More</span>
                                <svg width="20" height="16" viewBox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.1111 0.5L19.5 8M19.5 8L12.1111 15.5M19.5 8L0.5 8" stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>

                            </button>
                        </div>

                        <div class="grid grid-cols-1 gap-6" x-show="visible" x-cloak>
                            <div>
                                <button onclick="quote_modal.showModal()" class="!m-0 !p-0 w-full">
                                    <img class="w-full" loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/11/festives-boxes-mobile.png')); ?>" alt="Festives Boxes">
                                </button>
                            </div>
                            <div>
                                <button onclick="quote_modal.showModal()" class="!m-0 !p-0 w-full">
                                    <img class="w-full" loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/11/coins-mobile.png')); ?>" alt="Coins">
                                </button>
                            </div>
                            <div>
                                <button onclick="quote_modal.showModal()" class="!m-0 !p-0 w-full">
                                    <img class="w-full" loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/11/solid-idols-mobile.png')); ?>" alt="Solid Idols">
                                </button>
                            </div>
                            <div>
                                <button onclick="quote_modal.showModal()" class="!m-0 !p-0 w-full">
                                    <img class="w-full" loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/11/ef-idols-mobile.png')); ?>" alt="EF Idols">
                                </button>
                            </div>
                            <div>
                                <button onclick="quote_modal.showModal()" class="!m-0 !p-0 w-full">
                                    <img class="w-full" loading="lazy" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/11/pooja-supplies-mobile.png')); ?>" alt="Pooja Supplies">
                                </button>
                            </div>
                        </div>







                    </div>
                </div>
            </div>


        </div>
    </section>


    <section class="py-10 text-black text-lg lg:text-xl font-normal">
        <div class="marquee-container py-4 lg:py-6" style="background: linear-gradient(90deg, #FFA74B 0%, #F78D1E 100%);">
           <div>Be it <b>Silver Diyas, Gold Pens,</b> or <b>custom-crafted Idols</b> — Emerald turns your gifting ideas into precious reality. Perfectly designed for brands that value excellence, elegance, and everlasting impressions.</div>
        </div>
    </section>

    <section style="border-radius: 0 0 80px 80px; background: linear-gradient(180deg, rgba(0, 0, 0, 0.00) 45%, #F78D1E 100%);">
        <div class="px-4 sm:px-8 md:px-12 lg:px-20 pt-10 md:pt-12 lg:pt-16">
            <div class="text-center max-w-2xl mx-auto">
                <div class="text-[#F78D1E] !text-3xl  md:!text-4xl font-medium mb-4">Emerald - Your Trusted Partner</div>
                <div class="!text-[#939393] text-lg">For Unforgettable Corporate Celebrations</div>
            </div>




        </div>

        <div class="px-4 sm:px-8 pb-16 flex max-md:overflow-auto scrollbar-hide md:flex-wrap min-md:justify-center gap-6 lg:gap-8 mt-12 max-w-5xl mx-auto">

            <div class="size-52 p-8 aspect-square  border  border-[#C9C9C9] rounded-full text-center flex flex-col gap-3 items-center justify-center">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10" viewBox="0 0 87 88" fill="none">
                        <mask id="mask0_4258_1625" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="87" height="88">
                            <path d="M86.6038 0H0.96875V87.7759H86.6038V0Z" fill="white" />
                        </mask>
                        <g mask="url(#mask0_4258_1625)">
                            <mask id="mask1_4258_1625" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="7" y="-5" width="80" height="91">
                                <path d="M86.603 -4.28174H7.39062V85.635H86.603V-4.28174Z" fill="white" />
                            </mask>
                            <g mask="url(#mask1_4258_1625)">
                                <g filter="url(#filter0_d_4258_1625)">
                                    <mask id="path-3-inside-1_4258_1625" fill="white">
                                        <path d="M57.1841 2.14087C57.7987 2.14087 58.3975 2.33098 58.894 2.68379C59.3907 3.03661 59.7595 3.53394 59.9477 4.10427L63.1408 13.7737C64.4819 14.4132 65.7651 15.1317 66.9901 15.9407L77.185 13.802C77.7861 13.677 78.4123 13.741 78.9737 13.985C79.535 14.2291 80.0024 14.6406 80.3085 15.16L88.3552 28.7335C88.6624 29.2527 88.7926 29.8536 88.7269 30.4494C88.6611 31.0455 88.4029 31.6055 87.9895 32.0491L80.9936 39.5743C81.0955 41.0174 81.0955 42.4655 80.9936 43.9085L87.9895 51.445C88.4029 51.8886 88.6611 52.4487 88.7269 53.0447C88.7926 53.6405 88.6624 54.2414 88.3552 54.7606L80.3085 68.3397C80.0015 68.8582 79.5337 69.2684 78.9726 69.5114C78.4113 69.7544 77.7855 69.8176 77.185 69.6921L66.9901 67.5534C65.7709 68.3568 64.4819 69.0809 63.1466 69.7204L59.9477 79.3899C59.7595 79.9602 59.3907 80.4575 58.894 80.8103C58.3975 81.1631 57.7987 81.3532 57.1841 81.3532H41.0907C40.476 81.3532 39.8772 81.1631 39.3808 80.8103C38.8841 80.4575 38.5152 79.9602 38.327 79.3899L35.1397 69.7259C33.8023 69.0884 32.5122 68.3607 31.2788 67.5476L21.0898 69.6921C20.4886 69.8171 19.8624 69.7531 19.3011 69.5091C18.7397 69.265 18.2724 68.8535 17.9662 68.3342L9.91954 54.7606C9.61232 54.2414 9.48215 53.6405 9.54788 53.0447C9.6136 52.4487 9.87179 51.8886 10.2852 51.445L17.2812 43.9085C17.1799 42.4692 17.1799 41.0249 17.2812 39.5856L10.2852 32.0491C9.87179 31.6055 9.6136 31.0455 9.54788 30.4494C9.48215 29.8536 9.61232 29.2527 9.91954 28.7335L17.9662 15.1544C18.2732 14.6359 18.741 14.2257 19.3021 13.9827C19.8635 13.7397 20.4893 13.6765 21.0898 13.802L31.2788 15.9465C32.5096 15.1373 33.7986 14.4074 35.1397 13.7682L38.3328 4.10427C38.5203 3.53587 38.8875 3.03982 39.3818 2.68722C39.8762 2.3344 40.4722 2.14322 41.0847 2.14087H57.1783H57.1841ZM55.0592 7.79899H43.2155L39.9179 17.7967L37.6942 18.8547C36.601 19.376 35.5458 19.9696 34.536 20.6314L32.4807 21.9891L21.9373 19.7712L16.0155 29.7746L23.2437 37.5715L23.0694 39.9703C22.9862 41.1534 22.9862 42.3407 23.0694 43.5238L23.2437 45.9226L16.0039 53.7195L21.9316 63.7229L32.4749 61.5105L34.5302 62.8627C35.54 63.5245 36.5953 64.1181 37.6884 64.6394L39.9121 65.6975L43.2155 75.6951H55.0708L58.3802 65.6919L60.5979 64.6394C61.69 64.1194 62.7433 63.5257 63.7506 62.8627L65.7998 61.5105L76.349 63.7229L82.2708 53.7195L75.0368 45.9226L75.2111 43.5238C75.2948 42.3388 75.2948 41.1498 75.2111 39.9648L75.0368 37.5657L82.2766 29.7746L76.349 19.7712L65.7998 21.978L63.7506 20.6314C62.7433 19.9684 61.69 19.3747 60.5979 18.8547L58.3802 17.8022L55.065 7.79899H55.0592ZM49.1374 24.7729C53.7567 24.7729 58.1868 26.5614 61.4532 29.7447C64.7195 32.9277 66.5547 37.2452 66.5547 41.7471C66.5547 46.2489 64.7195 50.5662 61.4532 53.7494C58.1868 56.9327 53.7567 58.7212 49.1374 58.7212C44.518 58.7212 40.0879 56.9327 36.8216 53.7494C33.5552 50.5662 31.7201 46.2489 31.7201 41.7471C31.7201 37.2452 33.5552 32.9277 36.8216 29.7447C40.0879 26.5614 44.518 24.7729 49.1374 24.7729ZM49.1374 30.431C46.0577 30.431 43.1044 31.6233 40.9269 33.7453C38.7492 35.8676 37.5259 38.7458 37.5259 41.7471C37.5259 44.7484 38.7492 47.6265 40.9269 49.7488C43.1044 51.8708 46.0577 53.0631 49.1374 53.0631C52.217 53.0631 55.1703 51.8708 57.3478 49.7488C59.5255 47.6265 60.7488 44.7484 60.7488 41.7471C60.7488 38.7458 59.5255 35.8676 57.3478 33.7453C55.1703 31.6233 52.217 30.431 49.1374 30.431Z" />
                                    </mask>
                                    <path d="M57.1841 2.14087C57.7987 2.14087 58.3975 2.33098 58.894 2.68379C59.3907 3.03661 59.7595 3.53394 59.9477 4.10427L63.1408 13.7737C64.4819 14.4132 65.7651 15.1317 66.9901 15.9407L77.185 13.802C77.7861 13.677 78.4123 13.741 78.9737 13.985C79.535 14.2291 80.0024 14.6406 80.3085 15.16L88.3552 28.7335C88.6624 29.2527 88.7926 29.8536 88.7269 30.4494C88.6611 31.0455 88.4029 31.6055 87.9895 32.0491L80.9936 39.5743C81.0955 41.0174 81.0955 42.4655 80.9936 43.9085L87.9895 51.445C88.4029 51.8886 88.6611 52.4487 88.7269 53.0447C88.7926 53.6405 88.6624 54.2414 88.3552 54.7606L80.3085 68.3397C80.0015 68.8582 79.5337 69.2684 78.9726 69.5114C78.4113 69.7544 77.7855 69.8176 77.185 69.6921L66.9901 67.5534C65.7709 68.3568 64.4819 69.0809 63.1466 69.7204L59.9477 79.3899C59.7595 79.9602 59.3907 80.4575 58.894 80.8103C58.3975 81.1631 57.7987 81.3532 57.1841 81.3532H41.0907C40.476 81.3532 39.8772 81.1631 39.3808 80.8103C38.8841 80.4575 38.5152 79.9602 38.327 79.3899L35.1397 69.7259C33.8023 69.0884 32.5122 68.3607 31.2788 67.5476L21.0898 69.6921C20.4886 69.8171 19.8624 69.7531 19.3011 69.5091C18.7397 69.265 18.2724 68.8535 17.9662 68.3342L9.91954 54.7606C9.61232 54.2414 9.48215 53.6405 9.54788 53.0447C9.6136 52.4487 9.87179 51.8886 10.2852 51.445L17.2812 43.9085C17.1799 42.4692 17.1799 41.0249 17.2812 39.5856L10.2852 32.0491C9.87179 31.6055 9.6136 31.0455 9.54788 30.4494C9.48215 29.8536 9.61232 29.2527 9.91954 28.7335L17.9662 15.1544C18.2732 14.6359 18.741 14.2257 19.3021 13.9827C19.8635 13.7397 20.4893 13.6765 21.0898 13.802L31.2788 15.9465C32.5096 15.1373 33.7986 14.4074 35.1397 13.7682L38.3328 4.10427C38.5203 3.53587 38.8875 3.03982 39.3818 2.68722C39.8762 2.3344 40.4722 2.14322 41.0847 2.14087H57.1783H57.1841ZM55.0592 7.79899H43.2155L39.9179 17.7967L37.6942 18.8547C36.601 19.376 35.5458 19.9696 34.536 20.6314L32.4807 21.9891L21.9373 19.7712L16.0155 29.7746L23.2437 37.5715L23.0694 39.9703C22.9862 41.1534 22.9862 42.3407 23.0694 43.5238L23.2437 45.9226L16.0039 53.7195L21.9316 63.7229L32.4749 61.5105L34.5302 62.8627C35.54 63.5245 36.5953 64.1181 37.6884 64.6394L39.9121 65.6975L43.2155 75.6951H55.0708L58.3802 65.6919L60.5979 64.6394C61.69 64.1194 62.7433 63.5257 63.7506 62.8627L65.7998 61.5105L76.349 63.7229L82.2708 53.7195L75.0368 45.9226L75.2111 43.5238C75.2948 42.3388 75.2948 41.1498 75.2111 39.9648L75.0368 37.5657L82.2766 29.7746L76.349 19.7712L65.7998 21.978L63.7506 20.6314C62.7433 19.9684 61.69 19.3747 60.5979 18.8547L58.3802 17.8022L55.065 7.79899H55.0592ZM49.1374 24.7729C53.7567 24.7729 58.1868 26.5614 61.4532 29.7447C64.7195 32.9277 66.5547 37.2452 66.5547 41.7471C66.5547 46.2489 64.7195 50.5662 61.4532 53.7494C58.1868 56.9327 53.7567 58.7212 49.1374 58.7212C44.518 58.7212 40.0879 56.9327 36.8216 53.7494C33.5552 50.5662 31.7201 46.2489 31.7201 41.7471C31.7201 37.2452 33.5552 32.9277 36.8216 29.7447C40.0879 26.5614 44.518 24.7729 49.1374 24.7729ZM49.1374 30.431C46.0577 30.431 43.1044 31.6233 40.9269 33.7453C38.7492 35.8676 37.5259 38.7458 37.5259 41.7471C37.5259 44.7484 38.7492 47.6265 40.9269 49.7488C43.1044 51.8708 46.0577 53.0631 49.1374 53.0631C52.217 53.0631 55.1703 51.8708 57.3478 49.7488C59.5255 47.6265 60.7488 44.7484 60.7488 41.7471C60.7488 38.7458 59.5255 35.8676 57.3478 33.7453C55.1703 31.6233 52.217 30.431 49.1374 30.431Z" fill="white" />
                                    <path d="M57.1841 2.14087C57.7987 2.14087 58.3975 2.33098 58.894 2.68379C59.3907 3.03661 59.7595 3.53394 59.9477 4.10427L63.1408 13.7737C64.4819 14.4132 65.7651 15.1317 66.9901 15.9407L77.185 13.802C77.7861 13.677 78.4123 13.741 78.9737 13.985C79.535 14.2291 80.0024 14.6406 80.3085 15.16L88.3552 28.7335C88.6624 29.2527 88.7926 29.8536 88.7269 30.4494C88.6611 31.0455 88.4029 31.6055 87.9895 32.0491L80.9936 39.5743C81.0955 41.0174 81.0955 42.4655 80.9936 43.9085L87.9895 51.445C88.4029 51.8886 88.6611 52.4487 88.7269 53.0447C88.7926 53.6405 88.6624 54.2414 88.3552 54.7606L80.3085 68.3397C80.0015 68.8582 79.5337 69.2684 78.9726 69.5114C78.4113 69.7544 77.7855 69.8176 77.185 69.6921L66.9901 67.5534C65.7709 68.3568 64.4819 69.0809 63.1466 69.7204L59.9477 79.3899C59.7595 79.9602 59.3907 80.4575 58.894 80.8103C58.3975 81.1631 57.7987 81.3532 57.1841 81.3532H41.0907C40.476 81.3532 39.8772 81.1631 39.3808 80.8103C38.8841 80.4575 38.5152 79.9602 38.327 79.3899L35.1397 69.7259C33.8023 69.0884 32.5122 68.3607 31.2788 67.5476L21.0898 69.6921C20.4886 69.8171 19.8624 69.7531 19.3011 69.5091C18.7397 69.265 18.2724 68.8535 17.9662 68.3342L9.91954 54.7606C9.61232 54.2414 9.48215 53.6405 9.54788 53.0447C9.6136 52.4487 9.87179 51.8886 10.2852 51.445L17.2812 43.9085C17.1799 42.4692 17.1799 41.0249 17.2812 39.5856L10.2852 32.0491C9.87179 31.6055 9.6136 31.0455 9.54788 30.4494C9.48215 29.8536 9.61232 29.2527 9.91954 28.7335L17.9662 15.1544C18.2732 14.6359 18.741 14.2257 19.3021 13.9827C19.8635 13.7397 20.4893 13.6765 21.0898 13.802L31.2788 15.9465C32.5096 15.1373 33.7986 14.4074 35.1397 13.7682L38.3328 4.10427C38.5203 3.53587 38.8875 3.03982 39.3818 2.68722C39.8762 2.3344 40.4722 2.14322 41.0847 2.14087H57.1783H57.1841ZM55.0592 7.79899H43.2155L39.9179 17.7967L37.6942 18.8547C36.601 19.376 35.5458 19.9696 34.536 20.6314L32.4807 21.9891L21.9373 19.7712L16.0155 29.7746L23.2437 37.5715L23.0694 39.9703C22.9862 41.1534 22.9862 42.3407 23.0694 43.5238L23.2437 45.9226L16.0039 53.7195L21.9316 63.7229L32.4749 61.5105L34.5302 62.8627C35.54 63.5245 36.5953 64.1181 37.6884 64.6394L39.9121 65.6975L43.2155 75.6951H55.0708L58.3802 65.6919L60.5979 64.6394C61.69 64.1194 62.7433 63.5257 63.7506 62.8627L65.7998 61.5105L76.349 63.7229L82.2708 53.7195L75.0368 45.9226L75.2111 43.5238C75.2948 42.3388 75.2948 41.1498 75.2111 39.9648L75.0368 37.5657L82.2766 29.7746L76.349 19.7712L65.7998 21.978L63.7506 20.6314C62.7433 19.9684 61.69 19.3747 60.5979 18.8547L58.3802 17.8022L55.065 7.79899H55.0592ZM49.1374 24.7729C53.7567 24.7729 58.1868 26.5614 61.4532 29.7447C64.7195 32.9277 66.5547 37.2452 66.5547 41.7471C66.5547 46.2489 64.7195 50.5662 61.4532 53.7494C58.1868 56.9327 53.7567 58.7212 49.1374 58.7212C44.518 58.7212 40.0879 56.9327 36.8216 53.7494C33.5552 50.5662 31.7201 46.2489 31.7201 41.7471C31.7201 37.2452 33.5552 32.9277 36.8216 29.7447C40.0879 26.5614 44.518 24.7729 49.1374 24.7729ZM49.1374 30.431C46.0577 30.431 43.1044 31.6233 40.9269 33.7453C38.7492 35.8676 37.5259 38.7458 37.5259 41.7471C37.5259 44.7484 38.7492 47.6265 40.9269 49.7488C43.1044 51.8708 46.0577 53.0631 49.1374 53.0631C52.217 53.0631 55.1703 51.8708 57.3478 49.7488C59.5255 47.6265 60.7488 44.7484 60.7488 41.7471C60.7488 38.7458 59.5255 35.8676 57.3478 33.7453C55.1703 31.6233 52.217 30.431 49.1374 30.431Z" stroke="black" stroke-width="2" mask="url(#path-3-inside-1_4258_1625)" />
                                </g>
                                <path d="M30.9427 54.5915L20.2383 69.5776L32.0131 72.7889L39.5062 63.155C47.5165 63.9327 53.4218 63.1547 56.6332 58.873C59.8445 54.5912 59.3178 48.3763 56.6332 42.8166L46.9992 35.3236C40.7646 34.4473 35.2244 35.3236 32.0131 39.6053C28.8018 43.8871 29.2993 46.6345 30.9427 54.5915Z" fill="black" />
                            </g>
                            <path d="M34.5954 42.0891C37.4128 38.6314 41.9146 37.1028 46.1499 38.0844L40.4804 45.0422L39.8043 45.872L40.6342 46.5481L47.2767 51.9607L48.1065 52.6368L48.7828 51.807L54.4522 44.8491C56.269 48.799 55.6809 53.5167 52.8635 56.9744C49.5308 61.0645 44.2865 62.5053 39.6718 60.758L38.9504 60.4848L38.4629 61.0827L18.617 85.439C18.5001 85.5825 18.4108 85.6015 18.3798 85.6047C18.3485 85.608 18.2573 85.6073 18.1139 85.4902L13.6855 81.882C13.5495 81.7711 13.5476 81.7068 13.5472 81.6893C13.5459 81.6488 13.5589 81.4709 13.8146 81.1573L33.6605 56.8012L34.1477 56.203L33.7345 55.5516C31.0839 51.3732 31.4519 45.9469 34.5954 42.0891Z" stroke="white" stroke-width="2.36585" />
                        </g>
                        <defs>
                            <filter id="filter0_d_4258_1625" x="5.53125" y="2.14087" width="87.2109" height="87.2124" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                <feOffset dy="4" />
                                <feGaussianBlur stdDeviation="2" />
                                <feComposite in2="hardAlpha" operator="out" />
                                <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0" />
                                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_4258_1625" />
                                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_4258_1625" result="shape" />
                            </filter>
                        </defs>
                    </svg>
                </div>
                <div>Customization that defines your brand</div>
            </div>
            <div class="size-52 p-8 aspect-square  border  border-[#C9C9C9] rounded-full text-center flex flex-col gap-3 items-center justify-center">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10" viewBox="0 0 93 90" fill="none">
                        <path d="M77.583 42.5002C80.5147 39.919 85.0452 39.8104 88.1074 42.2454C89.8353 43.6219 89.9551 46.1277 88.3779 47.6497L70.4834 64.9338C69.1747 66.1987 67.2342 67.2013 64.8955 67.9778C62.5631 68.7521 59.8712 69.2897 57.0938 69.6477C51.5383 70.3638 45.6921 70.3547 41.8057 70.1096H41.8066C38.5751 69.8985 35.3727 71.1116 32.998 73.4045L31.7734 74.5881L31.4014 74.9475L31.7734 75.3069L31.9502 75.4778C33.4779 76.9533 33.478 79.3468 31.9502 80.8225L26.9473 85.6555C25.4086 87.1393 22.8984 87.1385 21.3643 85.6555L4.66016 69.5217C3.12821 68.0433 3.12923 65.6548 4.66016 64.177L9.66406 59.345C10.9551 58.0971 12.937 57.9075 14.4561 58.7717L14.752 58.9407L15.0166 58.7268L25.9658 49.8918C26.9508 49.0979 27.9556 48.4727 28.958 48.0227L29.3877 47.8411C35.5059 45.4011 41.6017 46.8839 44.7197 48.0002C46.0576 48.4795 47.4807 48.7219 48.9473 48.7219H60.1436C62.6287 48.7219 64.8667 49.8649 66.2773 51.7346L66.6016 52.1653L67.0068 51.8088L77.583 42.5002ZM13.791 60.4065C13.0137 59.7949 11.8981 59.7939 11.1201 60.4065L10.959 60.5471L5.95508 65.3801C5.11354 66.1947 5.12116 67.5152 5.95508 68.3186V68.3196L22.6582 84.4534L22.6592 84.4543C23.4343 85.1999 24.6593 85.2481 25.4922 84.593L25.6533 84.4524L30.6553 79.6204L30.6562 79.6194C31.4423 78.858 31.4905 77.6537 30.8027 76.8381L30.6562 76.6809C30.6525 76.6773 30.6449 76.6702 30.6338 76.6594C30.6107 76.6371 30.5713 76.6001 30.5186 76.5491C30.413 76.4471 30.2504 76.2893 30.0381 76.0842C29.6133 75.6739 28.9908 75.0726 28.2344 74.342C26.7216 72.881 24.6735 70.9027 22.6006 68.9006C18.455 64.8966 14.2101 60.7974 13.9521 60.5481V60.5471L13.791 60.4065ZM30.3076 77.0393C30.293 77.0252 30.2398 76.9744 30.1523 76.8899C30.3394 76.7079 30.6044 76.6861 30.6514 76.6838L30.3076 77.0393ZM86.9395 43.5637C84.5695 41.6785 81.0847 41.7608 78.8174 43.759L67.6064 53.6252L67.3721 53.8323L67.4551 54.134C67.6052 54.6761 67.6889 55.236 67.7041 55.8069L67.707 56.053C67.692 58.0988 65.9352 59.801 63.751 59.801H38.5859C38.0684 59.8009 37.6787 59.4003 37.6787 58.9417C37.6788 58.483 38.0686 58.0824 38.5859 58.0823H63.752C64.8283 58.0821 65.7606 57.2991 65.8799 56.2532L65.8926 56.0403C65.9178 52.973 63.3585 50.4407 60.1436 50.4407H48.9473C47.2567 50.4407 45.6184 50.1588 44.0771 49.6067C41.2617 48.598 35.6569 47.2053 30.0908 49.4241C29.1033 49.8176 28.1115 50.4177 27.1416 51.1995V51.2004L16.5586 59.7385L16.1201 60.093L16.5205 60.4827V60.4836H16.5215L16.54 60.5022C16.5574 60.519 16.5841 60.5451 16.6123 60.5725C16.6688 60.6275 16.7322 60.6887 16.7383 60.6946C16.7706 60.726 16.8074 60.7619 16.8486 60.802C17.7231 61.6526 20.6996 64.5479 29.7832 73.384L30.1299 73.7219L30.4785 73.385L31.7031 72.2024C34.4529 69.5464 38.1815 68.1678 41.9258 68.3938V68.3948C45.3002 68.6071 50.8458 68.6401 56.1611 68.0344C58.8188 67.7316 61.4325 67.2675 63.6943 66.5803C65.946 65.8962 67.8993 64.9767 69.1885 63.7317L87.083 46.4475C87.9214 45.6363 87.8623 44.296 86.9395 43.5637Z" fill="white" stroke="white" />
                        <path d="M77.1506 12.1223C77.1506 11.2424 76.801 10.3986 76.1789 9.77637C75.5567 9.15419 74.7128 8.80465 73.8329 8.80465H69.7721C70.2546 8.00312 70.5113 7.08606 70.5153 6.15053C70.5153 4.7427 69.956 3.39252 68.9605 2.39703C67.965 1.40155 66.6149 0.842285 65.207 0.842285C63.8923 0.843247 62.5982 1.16976 61.4404 1.79267C60.2826 2.41557 59.297 3.31549 58.5717 4.41208C57.8464 3.31549 56.8609 2.41557 55.703 1.79267C54.5452 1.16976 53.2512 0.843247 51.9364 0.842285C50.5286 0.842285 49.1784 1.40155 48.1829 2.39703C47.1874 3.39252 46.6282 4.7427 46.6282 6.15053C46.6321 7.08606 46.8889 8.00312 47.3713 8.80465H43.3105C42.4306 8.71666 41.5518 8.98181 40.8674 9.54178C40.183 10.1017 39.7491 10.9106 39.6611 11.7905C39.5731 12.6704 39.8383 13.5492 40.3982 14.2336C40.9582 14.918 41.7671 15.352 42.647 15.44V34.0188C42.647 35.0747 43.0664 36.0873 43.813 36.8339C44.5597 37.5806 45.5723 38 46.6282 38H70.5153C71.5711 38 72.5838 37.5806 73.3304 36.8339C74.077 36.0873 74.4964 35.0747 74.4964 34.0188V15.44C75.2571 15.2849 75.9393 14.8679 76.4242 14.2617C76.9092 13.6555 77.1662 12.8985 77.1506 12.1223ZM65.207 3.49641C65.9109 3.49641 66.586 3.77604 67.0838 4.27378C67.5815 4.77153 67.8611 5.44661 67.8611 6.15053C67.8611 6.85445 67.5815 7.52953 67.0838 8.02728C66.586 8.52502 65.9109 8.80465 65.207 8.80465H59.8988C59.8988 7.39682 60.458 6.04665 61.4535 5.05116C62.449 4.05567 63.7992 3.49641 65.207 3.49641ZM49.2823 6.15053C49.2823 5.44661 49.5619 4.77153 50.0597 4.27378C50.5574 3.77604 51.2325 3.49641 51.9364 3.49641C53.3442 3.49641 54.6944 4.05567 55.6899 5.05116C56.6854 6.04665 57.2447 7.39682 57.2447 8.80465H51.9364C51.2325 8.80465 50.5574 8.52502 50.0597 8.02728C49.5619 7.52953 49.2823 6.85445 49.2823 6.15053ZM45.3011 34.0188V15.44H57.2447V35.3459H46.6282C46.2762 35.3459 45.9387 35.2061 45.6898 34.9572C45.4409 34.7083 45.3011 34.3708 45.3011 34.0188ZM71.8423 34.0188C71.8423 34.3708 71.7025 34.7083 71.4536 34.9572C71.2048 35.2061 70.8672 35.3459 70.5153 35.3459H59.8988V15.44H71.8423V34.0188ZM73.8329 12.7858H43.3105C43.1345 12.7858 42.9658 12.7159 42.8413 12.5915C42.7169 12.4671 42.647 12.2983 42.647 12.1223C42.647 11.9463 42.7169 11.7776 42.8413 11.6531C42.9658 11.5287 43.1345 11.4588 43.3105 11.4588H73.8329C74.0089 11.4588 74.1777 11.5287 74.3021 11.6531C74.4265 11.7776 74.4964 11.9463 74.4964 12.1223C74.4964 12.2983 74.4265 12.4671 74.3021 12.5915C74.1777 12.7159 74.0089 12.7858 73.8329 12.7858Z" fill="white" />
                    </svg>
                </div>
                <div>Extensive product Portfolio</div>
            </div>
            <div class="size-52 p-8 aspect-square  border  border-[#C9C9C9] rounded-full text-center flex flex-col gap-3 items-center justify-center">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10" viewBox="0 0 119 86" fill="none">
                        <path d="M59.4983 81.0052C80.2879 81.0052 97.1412 64.1519 97.1412 43.3623C97.1412 22.5728 80.2879 5.71948 59.4983 5.71948C38.7088 5.71948 21.8555 22.5728 21.8555 43.3623C21.8555 64.1519 38.7088 81.0052 59.4983 81.0052Z" fill="white" />
                        <path d="M59.5006 76.1481C77.6076 76.1481 92.2863 61.4694 92.2863 43.3624C92.2863 25.2553 77.6076 10.5767 59.5006 10.5767C41.3935 10.5767 26.7148 25.2553 26.7148 43.3624C26.7148 61.4694 41.3935 76.1481 59.5006 76.1481Z" fill="black" />
                        <path d="M60.7149 64.0051L51.9654 59.4353C49.4713 58.1352 47.3854 56.1946 45.9319 53.8214C44.4782 51.4482 43.7119 48.7318 43.7149 45.9642V27.9236C43.7156 27.1875 44.0143 26.482 44.5457 25.9618C45.0768 25.4413 45.7969 25.1487 46.5483 25.1479H74.8814C75.6328 25.1487 76.3529 25.4413 76.884 25.9618C77.4154 26.482 77.7141 27.1875 77.7149 27.9236V45.9642C77.7178 48.7318 76.9516 51.4482 75.4978 53.8214C74.0443 56.1946 71.9584 58.1352 69.4643 59.4353L60.7149 64.0051ZM46.5483 27.9236V45.9642C46.5458 48.2288 47.1731 50.4512 48.3627 52.3929C49.5522 54.3348 51.259 55.9226 53.2999 56.9858L60.7149 60.8591L68.1298 56.9872C70.171 55.9238 71.878 54.3357 73.0675 52.3938C74.2571 50.4517 74.8841 48.2291 74.8814 45.9642V27.9236H46.5483Z" fill="white" />
                        <path d="M59.0963 45.0669L55.4272 41.0564L53.4297 43.2397L59.0963 49.4337L70.4297 37.0456L68.4322 34.8623L59.0963 45.0669Z" fill="white" />
                        <path d="M29.5519 25.7504L14.9805 16.0361" stroke="white" stroke-width="3" />
                        <path d="M104.837 71.8932L90.2656 62.179" stroke="white" stroke-width="3" />
                        <path d="M9.71429 20.2909C15.0793 20.2909 19.4286 15.9416 19.4286 10.5766C19.4286 5.21154 15.0793 0.862305 9.71429 0.862305C4.34923 0.862305 0 5.21154 0 10.5766C0 15.9416 4.34923 20.2909 9.71429 20.2909Z" fill="white" />
                        <path d="M109.285 85.8624C114.65 85.8624 118.999 81.5132 118.999 76.1481C118.999 70.7831 114.65 66.4338 109.285 66.4338C103.92 66.4338 99.5703 70.7831 99.5703 76.1481C99.5703 81.5132 103.92 85.8624 109.285 85.8624Z" fill="white" />
                    </svg>
                </div>
                <div>End-to-End Solutions</div>
            </div>
            <div class="size-52 p-8 aspect-square  border  border-[#C9C9C9] rounded-full text-center flex flex-col gap-3 items-center justify-center">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10" viewBox="0 0 83 82" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M46.2586 39.9644C45.4747 41.9764 44.3859 43.8563 43.03 45.5384C43.8748 46.4237 44.8025 47.2263 45.8006 47.9352C46.3607 48.3077 46.9427 48.6465 47.5433 48.9497C50.8182 50.5152 54.4742 51.111 58.0781 50.6664C57.49 48.8429 56.5529 47.1506 55.3187 45.6833C52.974 42.8857 49.8028 40.8996 46.2586 40.009M12.744 15.0487C13.1797 14.7366 13.6377 14.4467 14.0958 14.168C16.6039 12.6728 19.3856 11.6916 22.2783 11.282C25.171 10.8724 28.1164 11.0425 30.9424 11.7823C35.1506 12.9305 38.9319 15.2782 41.8235 18.538C42.4373 18.0397 43.0829 17.5817 43.7562 17.1668C46.7979 15.2555 50.3541 14.3216 53.9446 14.4913C56.3312 14.6574 58.6379 15.4179 60.6539 16.7032C62.6699 17.9886 64.3308 19.7577 65.4848 21.849C67.0786 24.6962 67.5752 28.0263 66.8812 31.2132C66.5838 32.5093 66.0084 33.7256 65.1945 34.7784C64.3806 35.8311 63.3477 36.6952 62.1668 37.3112C60.0151 38.3904 57.537 38.6289 55.2182 37.9801C54.0745 37.7026 53.0278 37.1205 52.1896 36.2959C51.3515 35.4713 50.7534 34.4351 50.4591 33.2979C50.199 32.3447 50.1975 31.3397 50.4547 30.3858C50.7118 29.4318 51.2184 28.5632 51.9226 27.8689C52.5296 27.3526 53.2587 26.9997 54.0408 26.8436C54.8228 26.6876 55.6319 26.7335 56.3912 26.977L57.5083 27.278L56.9051 29.5076L55.7879 29.2066C55.3933 29.0598 54.9671 29.0185 54.5517 29.087C54.1362 29.1554 53.7459 29.3312 53.4195 29.5968C53.0102 30.0252 52.7221 30.5543 52.5847 31.1301C52.4473 31.7059 52.4656 32.3078 52.6375 32.8743C52.8363 33.6211 53.2359 34.2994 53.7931 34.8358C54.3504 35.3722 55.0441 35.7463 55.7991 35.9177C57.5713 36.4176 59.4664 36.2428 61.1167 35.4272C62.0069 34.9571 62.7844 34.3001 63.3957 33.5014C64.0071 32.7028 64.4377 31.7814 64.6581 30.8008C65.2302 28.1425 64.8091 25.3673 63.4739 22.9972C62.5209 21.2254 61.1361 19.7217 59.4472 18.6248C57.7584 17.5279 55.8199 16.8731 53.8105 16.7209C50.686 16.5725 47.5907 17.3816 44.9403 19.0397C44.3533 19.4053 43.7899 19.8074 43.2534 20.2437C46.3127 24.1424 47.8632 29.0098 47.6215 33.9556C47.5327 35.2603 47.3119 36.5526 46.9624 37.8128C50.8964 38.8442 54.4107 41.073 57.0168 44.1895C58.5002 45.9767 59.6094 48.0427 60.2789 50.2651C64.137 49.4921 67.6854 47.6132 70.4896 44.8584C72.338 43.0025 73.7969 40.7975 74.781 38.3722C75.765 35.947 76.2545 33.3502 76.2206 30.7339C76.0419 22.005 70.3444 13.867 63.284 9.07339C52.6487 1.87181 39.9467 0.60094 27.8479 4.61421C23.9379 5.95196 15.8944 11.1469 12.7328 15.0041L12.744 15.0487ZM44.7504 37.3446C45.077 36.1792 45.2865 34.9842 45.376 33.7773C45.4207 33.1091 45.4207 32.4388 45.376 31.7706C45.093 28.1593 43.7787 24.7045 41.5889 21.8155C40.3062 23.2389 39.3054 24.8919 38.6396 26.6872C37.3887 30.1135 37.248 33.8454 38.2374 37.3558C40.3916 37.019 42.5851 37.019 44.7393 37.3558L44.7504 37.3446ZM41.5219 43.8216C42.5319 42.5005 43.3656 41.054 44.0019 39.5185C42.3516 39.3066 40.6809 39.3066 39.0306 39.5185C39.6623 41.0598 40.4962 42.5106 41.5107 43.8327L41.5219 43.8216ZM21.0556 26.0517C18.4548 26.8828 16.2492 28.6357 14.8554 30.9791C13.8126 32.6945 13.2181 34.6437 13.1264 36.6479C13.0346 38.6522 13.4486 40.6473 14.3304 42.4504C15.7616 45.2233 18.0064 47.4945 20.7652 48.9608C21.3712 49.2877 21.9982 49.5745 22.642 49.8192C24.502 45.2242 27.9555 41.4496 32.3724 39.184C33.5359 38.615 34.7518 38.1596 36.0031 37.824C34.92 33.8974 35.0918 29.7313 36.4947 25.9068C37.3104 23.7337 38.5566 21.747 40.1589 20.0653C37.5758 17.1202 34.1918 14.9864 30.4174 13.9228C27.8818 13.2596 25.2392 13.1074 22.6439 13.4749C20.0487 13.8424 17.5529 14.7223 15.3023 16.0632C7.81735 20.5892 3.60569 29.5856 3.01359 38.0804C2.07519 50.8671 7.32581 62.4833 16.8775 70.9111C19.9832 73.6535 28.5741 78.0236 33.4448 78.8039C32.9533 78.581 32.4729 78.3468 32.0037 78.0904C29.4498 76.6695 27.2056 74.7545 25.4024 72.4574C23.5993 70.1604 22.2734 67.5275 21.5025 64.7129C20.4012 60.5032 20.5486 56.0649 21.927 51.9373C17.7783 50.4034 14.3471 47.3885 12.2971 43.476C11.2497 41.3308 10.7582 38.9577 10.8675 36.5739C10.9768 34.1901 11.6834 31.8717 12.9227 29.8309C14.5899 27.0078 17.2373 24.8935 20.363 23.889C21.6372 23.4991 22.9808 23.3888 24.3017 23.5659C25.6227 23.7429 26.8896 24.203 28.0155 24.9146C30.0239 26.2382 31.4658 28.2614 32.0596 30.589C32.3913 31.7111 32.4139 32.9018 32.1249 34.0357C31.8359 35.1696 31.246 36.2048 30.4174 37.0325C29.7131 37.7476 28.8303 38.2621 27.8601 38.5228C26.8898 38.7835 25.8675 38.7808 24.8986 38.5152C24.1417 38.2511 23.4662 37.7961 22.9377 37.1945C22.4091 36.5928 22.0455 35.8649 21.8823 35.0816L21.603 33.9668L23.8373 33.3983L24.1278 34.513C24.1996 34.9261 24.3772 35.3135 24.6435 35.6378C24.9097 35.9621 25.2554 36.2121 25.6471 36.3636C26.2241 36.4976 26.8261 36.4797 27.394 36.3116C27.9619 36.1436 28.4764 35.8311 28.8869 35.4049C29.4336 34.8575 29.8203 34.1717 30.0053 33.4213C30.1904 32.6709 30.1667 31.8844 29.937 31.1464C29.4919 29.3447 28.3831 27.7765 26.8313 26.7541C25.9775 26.2253 25.0185 25.8885 24.0211 25.7672C23.0236 25.6459 22.0116 25.743 21.0556 26.0517ZM39.9914 45.5718C38.6342 43.8887 37.5418 42.0092 36.7516 39.9978C35.5975 40.3029 34.4753 40.7173 33.4002 41.2353C32.7962 41.5308 32.2105 41.8621 31.6462 42.2274C28.6342 44.2645 26.2696 47.1193 24.8316 50.4546C26.7056 50.8597 28.6406 50.8975 30.5291 50.5661C34.1326 49.9404 37.445 48.1921 39.9914 45.5718ZM38.796 66.0952C40.8105 67.9286 43.4316 68.9566 46.158 68.9826C48.1682 69.0287 50.1577 68.57 51.9438 67.6487C53.7299 66.7273 55.2554 65.3728 56.38 63.7096C58.0781 61.0887 58.9283 58.0105 58.8154 54.8915C58.7937 54.2041 58.7265 53.5189 58.6143 52.8403C53.6993 53.5315 48.6992 52.4354 44.527 49.7523C43.4409 49.022 42.4305 48.1854 41.5107 47.2552C38.6529 50.1746 34.9483 52.1243 30.9201 52.8292C28.6286 53.2262 26.2805 53.158 24.0161 52.6285C22.7671 56.3468 22.6236 60.3464 23.6027 64.1443C24.2973 66.6669 25.4876 69.0264 27.1043 71.0857C28.7211 73.145 30.7321 74.8629 33.0203 76.1395C40.684 80.2643 50.6043 79.4505 58.3462 75.8051C69.9087 70.2311 77.3378 59.8747 79.9072 47.4001C80.7339 43.3422 80.2312 33.7438 78.4773 29.1397C78.4773 29.6748 78.5555 30.2545 78.5667 30.745C78.6119 33.6598 78.074 36.5543 76.9845 39.2591C75.8949 41.9639 74.2755 44.4245 72.2212 46.4971C69.1124 49.5567 65.1816 51.6515 60.9045 52.5282C61.0395 53.3055 61.1179 54.0917 61.1391 54.8804C61.2623 58.4661 60.2797 62.0033 58.3238 65.0139C56.9887 66.9948 55.1757 68.6089 53.0517 69.7076C50.9278 70.8063 48.561 71.3544 46.1692 71.3013C42.8839 71.2622 39.7274 70.0205 37.299 67.812C36.3231 66.9071 35.5559 65.8014 35.0505 64.5714C34.5451 63.3414 34.3137 62.0165 34.3721 60.6885C34.511 58.2914 35.543 56.0329 37.2655 54.3564C38.0776 53.5082 39.1042 52.8946 40.2369 52.5807C41.3695 52.2667 42.5662 52.264 43.7003 52.5727C44.6752 52.8241 45.5651 53.3306 46.278 54.0401C46.9909 54.7496 47.501 55.6362 47.7556 56.6083C47.9017 57.3933 47.8428 58.2025 47.5845 58.9582C47.3263 59.7138 46.8773 60.3904 46.2809 60.9226L45.4766 61.7141L43.8232 60.0307L44.6387 59.2281C44.9592 58.9601 45.2048 58.614 45.3516 58.2233C45.4984 57.8326 45.5415 57.4107 45.4766 56.9985C45.3081 56.4313 44.9918 55.9189 44.56 55.5135C44.1282 55.1081 43.5964 54.8242 43.0188 54.6909C42.2709 54.4884 41.4817 54.4946 40.7371 54.7089C39.9924 54.9231 39.321 55.3372 38.796 55.906C37.4787 57.184 36.6827 58.9037 36.5617 60.7331C36.522 61.7351 36.7013 62.7337 37.0871 63.6597C37.473 64.5856 38.0561 65.4167 38.796 66.0952ZM0.5 41.0569C0.540982 49.5124 3.18511 57.7511 8.0743 64.6571C9.418 66.5895 10.9443 68.3889 12.6323 70.0305C13.1573 70.4987 13.6489 71.1453 14.5538 71.8922C14.8442 72.1374 14.956 72.1597 15.2464 72.405C20.3977 76.7825 26.5724 79.7925 33.1991 81.1561C38.1257 82.2709 41.0191 82.0368 45.9123 81.8139C50.1085 81.2997 54.207 80.1768 58.0781 78.4806C60.3752 77.5139 62.5592 76.299 64.5911 74.8575L70.7578 69.7295L71.3387 69.094L72.5564 67.7563L74.1762 65.7719C76.6024 62.6076 78.5311 59.0928 79.8961 55.3486C80.8174 52.8571 81.5055 50.2858 81.9516 47.6676C82.4648 44.6867 82.6186 41.6552 82.4097 38.6378C82.0484 32.4446 80.2918 26.4125 77.2708 20.9906L75.3269 17.8357C74.9694 17.334 74.6454 16.8435 74.2098 16.3196C73.7741 15.7956 73.5395 15.45 73.0926 14.9484L71.9084 13.566C69.8988 11.378 67.6759 9.39498 65.2725 7.64645L63.7644 6.62084C62.7638 5.94785 61.727 5.33007 60.6587 4.77028C60.0666 4.46928 59.6421 4.27977 59.0388 3.97877C56.1584 2.54116 53.101 1.48793 49.9452 0.846195C41.2498 -0.931313 32.2127 0.107567 24.1501 3.81155C21.9357 4.85874 19.8131 6.08932 17.8047 7.49038C17.2461 7.86941 16.8551 8.22615 16.3412 8.60518C14.4771 10.0214 12.7594 11.6197 11.2135 13.3765C10.8113 13.8224 10.4315 14.1903 10.0963 14.6474C7.05937 18.3341 4.66851 22.5064 3.02477 26.9882C2.81251 27.6236 2.60025 28.1699 2.43268 28.7718C1.61649 31.3563 1.05892 34.015 0.768116 36.7092L0.600544 40.0536C0.600544 40.2654 0.600544 40.3546 0.600544 40.4884C0.540337 40.6722 0.506487 40.8636 0.5 41.0569Z" fill="white" />
                    </svg>
                </div>
                <div>Trust of <br> EMERALD</div>
            </div>
            <div class="size-52 p-8 aspect-square  border  border-[#C9C9C9] rounded-full text-center flex flex-col gap-3 items-center justify-center">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10" viewBox="0 0 103 88" fill="none">
                        <path d="M42.2607 74.8497V79.4648C42.2607 84.0816 51.5614 86.0211 51.5614 86.0211H18.5383C18.5383 86.0211 27.7702 84.0816 27.7702 79.4664V74.8514M1.57422 67.8626H68.5255M63.2255 74.8497H6.87607C5.47078 74.8497 4.12321 74.3522 3.1291 73.4666C2.13476 72.581 1.5756 71.3796 1.57422 70.1265V37.6468C1.57514 36.3936 2.13384 35.192 3.12772 34.3061C4.1216 33.4201 5.46893 32.9223 6.87422 32.9219H63.2236C64.6291 32.9219 65.9772 33.4196 66.9713 34.3055C67.9656 35.1915 68.5245 36.3932 68.5255 37.6468V70.1265C68.5241 71.3796 67.9649 72.581 66.9706 73.4666C65.9765 74.3522 64.6308 74.8497 63.2255 74.8497Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M61.5993 28.3044H6.19141V37.5391H61.5993V28.3044Z" fill="#1C1003" />
                        <path d="M26.0859 19.0698C26.2831 19.0698 26.4749 19.1308 26.6342 19.2439C26.7935 19.357 26.9117 19.5166 26.972 19.6992L27.9957 22.7992C28.4258 23.0043 28.8369 23.2347 29.2299 23.4942L32.4982 22.8085C32.691 22.7683 32.8916 22.7889 33.0717 22.8671C33.2516 22.9454 33.4014 23.0772 33.4995 23.2437L36.0794 27.5955C36.1778 27.7619 36.2196 27.9545 36.1986 28.1454C36.1776 28.3366 36.0947 28.5162 35.9622 28.6584L33.7193 31.071C33.7519 31.5336 33.7519 31.9979 33.7193 32.4603L35.9622 34.8766C36.0947 35.0188 36.1776 35.1984 36.1986 35.3895C36.2196 35.5805 36.1778 35.773 36.0794 35.9395L33.4995 40.2931C33.4012 40.4591 33.2513 40.5907 33.0713 40.6688C32.8914 40.7466 32.6908 40.7669 32.4982 40.7265L29.2299 40.0408C28.8388 40.2985 28.4258 40.5307 27.9975 40.7357L26.972 43.8358C26.9117 44.0184 26.7935 44.1779 26.6342 44.2911C26.4749 44.4042 26.2831 44.4651 26.0859 44.4651H20.9265C20.7294 44.4651 20.5375 44.4042 20.3782 44.2911C20.2189 44.1779 20.1007 44.0184 20.0405 43.8358L19.0187 40.7376C18.5899 40.533 18.1762 40.2996 17.7807 40.0392L14.5142 40.7265C14.3214 40.7666 14.1208 40.7461 13.9408 40.6678C13.7609 40.5896 13.6111 40.4578 13.513 40.2913L10.933 35.9395C10.8347 35.773 10.7929 35.5805 10.8139 35.3895C10.8349 35.1984 10.9178 35.0188 11.0503 34.8766L13.2932 32.4603C13.2606 31.999 13.2606 31.5359 13.2932 31.0746L11.0503 28.6584C10.9178 28.5162 10.8349 28.3366 10.8139 28.1454C10.7929 27.9545 10.8347 27.7619 10.933 27.5955L13.513 23.2418C13.6113 23.0758 13.7611 22.9442 13.9412 22.8662C14.1211 22.7884 14.3217 22.7681 14.5142 22.8085L17.7807 23.4958C18.1755 23.2365 18.5886 23.0024 19.0187 22.7974L20.0423 19.6992C20.1023 19.517 20.2201 19.3579 20.3787 19.245C20.5371 19.1319 20.7282 19.0705 20.9247 19.0698H26.0859ZM25.4049 20.8837H21.6076L20.5505 24.0891L19.8375 24.4282C19.4871 24.5954 19.1489 24.7856 18.825 24.9978L18.1661 25.4332L14.7859 24.7221L12.8875 27.9291L15.2047 30.4287L15.1489 31.1979C15.1221 31.5772 15.1221 31.9577 15.1489 32.337L15.2047 33.1063L12.8838 35.6059L14.7841 38.8128L18.1642 38.1036L18.8231 38.5372C19.147 38.7493 19.4852 38.9396 19.8357 39.1067L20.5486 39.4459L21.6076 42.6512H25.4086L26.4694 39.444L27.1805 39.1067C27.5305 38.94 27.8682 38.7496 28.1912 38.5372L28.8482 38.1036L32.2302 38.8128L34.1286 35.6059L31.8096 33.1063L31.8654 32.337C31.8922 31.9572 31.8922 31.5759 31.8654 31.1961L31.8096 30.4271L34.1307 27.9291L32.2302 24.7221L28.8482 25.4295L28.1912 24.9978C27.8682 24.7854 27.5305 24.5949 27.1805 24.4282L26.4694 24.0909L25.4049 20.8837ZM23.5062 26.3257C24.9872 26.3257 26.4075 26.899 27.4547 27.9194C28.502 28.9401 29.0902 30.3241 29.0902 31.7675C29.0902 33.2109 28.502 34.5949 27.4547 35.6156C26.4075 36.636 24.9872 37.2092 23.5062 37.2092C22.0252 37.2092 20.6049 36.636 19.5577 35.6156C18.5105 34.5949 17.9223 33.2109 17.9223 31.7675C17.9223 30.3241 18.5105 28.9401 19.5577 27.9194C20.6049 26.899 22.0252 26.3257 23.5062 26.3257ZM23.5062 28.1396C22.5188 28.1396 21.572 28.5217 20.8739 29.2021C20.1758 29.8825 19.7835 30.8052 19.7835 31.7675C19.7835 32.7297 20.1758 33.6525 20.8739 34.3329C21.572 35.0132 22.5188 35.3953 23.5062 35.3953C24.4936 35.3953 25.4404 35.0132 26.1386 34.3329C26.8367 33.6525 27.229 32.7297 27.229 31.7675C27.229 30.8052 26.8367 29.8825 26.1386 29.2021C25.4404 28.5217 24.4936 28.1396 23.5062 28.1396Z" fill="white" />
                        <path d="M102.002 70.0046H81.8008V86.4539H102.002V70.0046Z" stroke="white" stroke-width="2" />
                        <path d="M85.6498 63.2229L82.5234 70.7261H101.281L98.1549 63.2229H85.6498Z" stroke="white" stroke-width="2" />
                        <path d="M91.557 12.6161C92.803 12.6161 93.8132 11.606 93.8132 10.36C93.8132 9.11389 92.803 8.10376 91.557 8.10376C90.3109 8.10376 89.3008 9.11389 89.3008 10.36C89.3008 11.606 90.3109 12.6161 91.557 12.6161Z" stroke="white" stroke-width="2" />
                        <path d="M52.1663 12.6161C53.4124 12.6161 54.4226 11.606 54.4226 10.36C54.4226 9.11389 53.4124 8.10376 52.1663 8.10376C50.9203 8.10376 49.9102 9.11389 49.9102 10.36C49.9102 11.606 50.9203 12.6161 52.1663 12.6161Z" stroke="white" stroke-width="2" />
                        <path d="M51.6532 17.2203C55.7247 17.2203 59.0252 13.9197 59.0252 9.8483C59.0252 5.77686 55.7247 2.47632 51.6532 2.47632C47.5818 2.47632 44.2812 5.77686 44.2812 9.8483C44.2812 13.9197 47.5818 17.2203 51.6532 17.2203Z" stroke="white" stroke-width="2" />
                        <path d="M53.8059 18.7812H47.457V21.3785H53.8059V18.7812Z" stroke="white" stroke-width="2" />
                        <path d="M48.2884 21.9556H45.0039V32.5069L48.7555 38.8377" stroke="white" stroke-width="2" />
                        <path d="M52.5078 21.9556H56.2594V32.5069L52.5078 38.8377" stroke="white" stroke-width="2" />
                        <path d="M46.5391 26.9021C47.9033 26.9021 52.7916 26.9021 55.0652 26.9021" stroke="white" stroke-width="2" />
                        <path d="M86.272 18.2041H52.5078L57.1974 15.3903L60.011 9.76319L57.1974 5.0736L52.5078 1.32202H87.21H92.8372L97.5268 4.13559L98.4648 7.88717V12.5768V62.2853H86.272V18.2041Z" stroke="white" stroke-width="2" />
                        <path d="M90.9625 17.0498C94.9868 17.0498 98.2492 13.7874 98.2492 9.76304C98.2492 5.73869 94.9868 2.47632 90.9625 2.47632C86.9382 2.47632 83.6758 5.73869 83.6758 9.76304C83.6758 13.7874 86.9382 17.0498 90.9625 17.0498Z" stroke="white" />
                    </svg>
                </div>
                <div>Own Manufacturing <br> Facilities</div>
            </div>
            <div class="size-52 p-8 aspect-square  border  border-[#C9C9C9] rounded-full text-center flex flex-col gap-3 items-center justify-center">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10" viewBox="0 0 89 90" fill="none">
                        <path d="M14.8258 52.4907L1.49219 71.5608L15.9725 75.8616L24.955 88.0001L38.4306 68.7901M74.1761 52.4907L87.5075 71.5586L73.0294 75.8594L64.0448 87.9979L50.5691 68.7877" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M79.2892 35.4336C79.2892 39.0669 76.087 42.1244 75.0342 45.3745C73.9838 48.6224 74.7017 53.0677 72.6464 55.8868C70.5914 58.7059 66.1943 59.3274 63.6138 61.4309C61.0333 63.5341 58.8358 67.4519 55.4915 68.5505C52.145 69.6493 48.3694 67.5458 44.7386 67.5458C41.1075 67.5458 37.2381 69.6011 33.9877 68.5505C30.7375 67.4977 28.6822 63.4355 25.8634 61.4309C23.0421 59.4238 18.6472 58.7059 16.5919 55.8868C14.5369 53.0655 15.3029 48.7188 14.2041 45.3745C13.1031 42.028 9.71094 39.0669 9.71094 35.4336C9.71094 31.8003 12.9129 28.745 13.9633 25.4946C15.0139 22.2445 14.2983 17.8014 16.3535 14.9826C18.4086 12.1635 22.8057 11.542 25.6248 9.43852C28.4439 7.33532 30.1642 3.41744 33.7468 2.31891C37.3319 1.21791 40.8689 3.3211 44.5 3.3211C48.131 3.3211 52.0005 1.26608 55.2531 2.31891C58.5011 3.36928 60.5561 7.43166 63.6138 9.43852C66.6713 11.4456 70.8298 12.1613 72.885 14.9826C74.9403 17.8039 74.1765 22.1504 75.275 25.4946C76.3738 28.8389 79.2892 31.8025 79.2892 35.4336Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M44.5531 14.2986C46.678 14.4483 48.6229 14.8521 49.9748 16.1816C51.3545 17.537 51.7932 19.5225 51.7932 21.9749C51.7932 22.8257 51.6806 23.8559 51.5619 24.8073C51.5105 25.2012 51.4611 25.5794 51.4118 25.9341L51.3012 26.779H55.353C56.8393 26.779 58.2111 26.9918 59.3773 27.5747C60.5869 28.1776 61.4765 29.125 62.0555 30.3936C63.1447 32.7848 63.1268 36.3186 62.4964 41.0185L62.3954 41.7867C62.1307 43.7761 61.9054 45.4741 61.6129 46.8687C61.2846 48.4347 60.8341 49.8154 60 50.9065C58.2409 53.2073 55.266 53.6091 50.9414 53.6091C46.3339 53.6091 42.8771 52.7858 39.9833 51.9861L38.7933 51.6512C36.7714 51.08 35.1327 50.6151 33.4763 50.4969C33.393 51.3491 32.9941 52.14 32.3576 52.7153C31.7211 53.2906 30.8924 53.6094 30.0332 53.6091H27.0684C26.151 53.6091 25.2712 53.2459 24.6224 52.5996C23.9738 51.953 23.6094 51.0764 23.6094 50.1621V29.4796C23.6094 27.5767 25.1589 26.0326 27.0684 26.0326H30.0332C30.9106 26.0326 31.755 26.3649 32.3957 26.9621C33.0367 27.5593 33.4257 28.3769 33.4842 29.2491C33.8398 29.214 34.188 29.127 34.5181 28.991C36.4176 28.1737 40.001 25.9695 40.001 20.7181V18.6439C40.001 16.2409 41.9815 14.1175 44.5531 14.2986ZM33.4923 47.5384C35.5854 47.6645 37.6014 48.2376 39.6552 48.8225L40.7778 49.1378C43.5568 49.906 46.7195 50.6544 50.9414 50.6544C55.4419 50.6544 56.8789 50.1147 57.642 49.1162C58.0688 48.5586 58.4087 47.7018 58.7093 46.2639C58.9781 44.9835 59.1875 43.4077 59.4584 41.3849L59.5572 40.6284C60.1897 35.901 60.0573 33.1532 59.3556 31.6167C59.0393 30.9234 58.6144 30.498 58.0512 30.2162C57.4483 29.9149 56.5884 29.7337 55.353 29.7337H50.6686C49.3226 29.7337 48.1129 28.6109 48.2749 27.1179C48.3263 26.6391 48.4034 26.0601 48.4826 25.475L48.6209 24.4369C48.7394 23.4875 48.8283 22.623 48.8283 21.9749C48.8283 19.7589 48.4074 18.7896 47.8935 18.2853C47.3499 17.7535 46.3636 17.3893 44.3455 17.2453C43.6517 17.1981 42.9658 17.7852 42.9658 18.6439V20.7181C42.9658 27.7107 38.0482 30.691 35.6921 31.7035C34.9568 32.0185 34.2018 32.1603 33.4923 32.2156V47.5384ZM27.0684 50.6544H30.0332C30.1642 50.6544 30.2901 50.6025 30.3827 50.5104C30.4754 50.418 30.5275 50.2926 30.5275 50.1621V29.4796C30.5275 29.3489 30.4754 29.2238 30.3827 29.1314C30.2901 29.039 30.1642 28.9871 30.0332 28.9871H27.0684C26.9374 28.9871 26.8116 29.039 26.719 29.1314C26.6263 29.2238 26.5742 29.3489 26.5742 29.4796V50.1621C26.5742 50.4339 26.7956 50.6544 27.0684 50.6544Z" fill="white" />
                    </svg>
                </div>
                <div>Quality <br> Assurance</div>
            </div>
            <div class="size-52 p-8 aspect-square  border  border-[#C9C9C9] rounded-full text-center flex flex-col gap-3 items-center justify-center">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10" viewBox="0 0 93 86" fill="none">
                        <path d="M84.6718 39.8011C81.7134 37.4484 77.3448 37.5524 74.5108 40.0475L64.8856 48.5188C63.5154 46.7025 61.3446 45.596 58.9411 45.596H48.7519C47.4679 45.596 46.2248 45.3834 45.0581 44.9656C42.1809 43.9354 36.5039 42.5453 30.7831 44.8266C29.6939 45.2615 28.6074 45.9113 27.5527 46.7616L17.5885 54.801C16.0397 53.92 14.0146 54.1078 12.6871 55.3908L8.13352 59.7882C6.55496 61.3116 6.55394 63.7818 8.13352 65.3064L23.3344 79.9889C24.9071 81.5093 27.4712 81.5091 29.0475 79.9889L33.6003 75.5903C35.1758 74.0685 35.1758 71.5939 33.6003 70.0721L33.4395 69.9168L34.5538 68.8402C36.6264 66.8389 39.416 65.7847 42.2239 65.9682C49.3407 66.4169 63.6255 66.0039 68.6666 61.1311L84.951 45.4027C86.5856 43.8255 86.4578 41.2239 84.6718 39.8011ZM31.7899 73.8416L27.2376 78.239C26.6599 78.7959 25.7208 78.7947 25.1442 78.2402L9.94391 63.5577C9.36911 63.005 9.36323 62.0992 9.94391 61.5372L14.4975 57.1398C15.0763 56.5818 16.0109 56.5824 16.5894 57.1398C17.0579 57.5923 32.0408 72.0636 31.7897 71.8213C32.3677 72.3805 32.3681 73.2818 31.7899 73.8416ZM83.1406 43.6539L66.8563 59.3824C62.469 63.62 48.4897 63.8836 42.3904 63.4995C38.8542 63.2859 35.3367 64.5864 32.7434 67.0915L31.6289 68.1678C15.094 52.0832 20.7967 57.6308 19.5632 56.4307L29.1938 48.66C30.0479 47.9716 30.9115 47.4512 31.7605 47.1129C36.6714 45.1552 41.6412 46.3799 44.1665 47.2844C45.6195 47.8049 47.1626 48.0696 48.7519 48.0696H58.9411C61.6267 48.0696 63.7389 50.1809 63.7178 52.7073C63.7123 53.4827 63.0422 54.1143 62.2244 54.1143H39.3231C38.6159 54.1143 38.0425 54.6674 38.0425 55.3511C38.0425 56.0348 38.6159 56.5879 39.3231 56.5879H62.224C64.4441 56.5879 66.2628 54.8548 66.2784 52.7256C66.2835 52.0867 66.2009 51.4599 66.0334 50.8547L76.2352 41.8764C78.1326 40.2037 81.0585 40.1337 83.0437 41.7135C83.6674 42.2084 83.7065 43.1063 83.1406 43.6539Z" fill="white" />
                        <path d="M44.6027 0C44.879 0 45.1481 0.0902559 45.3714 0.257787C45.5947 0.425116 45.7606 0.661201 45.8452 0.931766L47.281 5.52123C47.884 5.82465 48.461 6.1658 49.0119 6.54974L53.5959 5.53461C53.8662 5.47539 54.1477 5.50581 54.4003 5.62163C54.6526 5.73744 54.8627 5.93255 55.0004 6.17918L58.6186 12.6216C58.7567 12.8681 58.8153 13.1532 58.7857 13.436C58.7561 13.7187 58.6401 13.9846 58.4541 14.1951L55.3085 17.7668C55.3541 18.4518 55.3541 19.1391 55.3085 19.8239L58.4541 23.4008C58.6401 23.6116 58.7561 23.8773 58.7857 24.1602C58.8153 24.4429 58.7567 24.7281 58.6186 24.9745L55.0004 31.4196C54.8623 31.6656 54.652 31.8603 54.3997 31.9757C54.1473 32.091 53.8658 32.121 53.5959 32.0615L49.0119 31.0464C48.4637 31.4277 47.884 31.7715 47.2836 32.0749L45.8452 36.6642C45.7606 36.935 45.5947 37.171 45.3714 37.3384C45.1481 37.5059 44.879 37.5962 44.6027 37.5962H37.3662C37.09 37.5962 36.8206 37.5059 36.5973 37.3384C36.374 37.171 36.2083 36.935 36.1237 36.6642L34.6904 32.0776C34.089 31.775 33.509 31.4295 32.9544 31.0436L28.3731 32.0615C28.1027 32.1208 27.8212 32.0903 27.5687 31.9745C27.3164 31.8587 27.1063 31.6634 26.9686 31.417L23.3504 24.9745C23.2123 24.7281 23.1537 24.4429 23.1833 24.1602C23.2129 23.8773 23.3289 23.6116 23.5149 23.4008L26.6605 19.8239C26.615 19.1407 26.615 18.4554 26.6605 17.7723L23.5149 14.1951C23.3289 13.9846 23.2129 13.7187 23.1833 13.436C23.1537 13.1532 23.2123 12.8681 23.3504 12.6216L26.9686 6.17655C27.1065 5.93052 27.3168 5.73581 27.5693 5.62041C27.8216 5.505 28.1029 5.47499 28.3731 5.53461L32.9544 6.55238C33.5079 6.16844 34.0874 5.82201 34.6904 5.51859L36.1262 0.931766C36.2106 0.662012 36.3757 0.426738 36.5979 0.259207C36.8202 0.0918785 37.0882 0.00121693 37.3636 0H44.6001H44.6027ZM43.6472 2.68537H38.3217L36.8389 7.4306L35.8392 7.93279C35.3475 8.18023 34.8731 8.46195 34.419 8.77592L33.495 9.42049L28.7542 8.36784L26.0913 13.1157L29.3416 16.8162L29.2633 17.9548C29.2258 18.5163 29.2258 19.0799 29.2633 19.6413L29.3416 20.78L26.0863 24.4804L28.7516 29.2283L33.4923 28.1783L34.4164 28.82C34.8705 29.1342 35.3449 29.4159 35.8365 29.6634L36.8363 30.1656L38.3217 34.9108H43.6525L45.1404 30.1629L46.1377 29.6634C46.6287 29.4165 47.1023 29.1348 47.5552 28.82L48.4766 28.1783L53.22 29.2283L55.8827 24.4804L52.63 20.78L52.7083 19.6413C52.746 19.0789 52.746 18.5144 52.7083 17.9522L52.63 16.8136L55.8853 13.1157L53.22 8.36784L48.4766 9.41521L47.5552 8.77592C47.1023 8.46134 46.6287 8.17962 46.1377 7.93279L45.1404 7.43323L43.6499 2.68537H43.6472ZM40.9844 10.7417C43.0615 10.7417 45.0536 11.5905 46.5222 13.1013C47.9909 14.6123 48.816 16.6614 48.816 18.798C48.816 20.9347 47.9909 22.9838 46.5222 24.4946C45.0536 26.0057 43.0615 26.8543 40.9844 26.8543C38.9075 26.8543 36.9154 26.0057 35.4467 24.4946C33.9781 22.9838 33.1528 20.9347 33.1528 18.798C33.1528 16.6614 33.9781 14.6123 35.4467 13.1013C36.9154 11.5905 38.9075 10.7417 40.9844 10.7417ZM40.9844 13.4272C39.5997 13.4272 38.2718 13.9931 37.2926 15.0003C36.3136 16.0075 35.7633 17.3736 35.7633 18.798C35.7633 20.2226 36.3136 21.5886 37.2926 22.5958C38.2718 23.603 39.5997 24.1689 40.9844 24.1689C42.3692 24.1689 43.6971 23.603 44.6764 22.5958C45.6554 21.5886 46.2054 20.2226 46.2054 18.798C46.2054 17.3736 45.6554 16.0075 44.6764 15.0003C43.6971 13.9931 42.3692 13.4272 40.9844 13.4272Z" fill="white" />
                        <path d="M73.1303 16.8196C73.2838 16.8196 73.4333 16.867 73.5575 16.9553C73.6816 17.0435 73.7737 17.1676 73.8207 17.31L74.6184 19.7256C74.9533 19.8852 75.2739 20.0647 75.5798 20.2669L78.1266 19.7327C78.2767 19.7013 78.4331 19.7173 78.5734 19.7784C78.7136 19.8394 78.8304 19.942 78.9069 20.0718L80.9169 23.4626C80.9937 23.5922 81.0262 23.7423 81.0098 23.8912C80.9933 24.0401 80.9288 24.18 80.8256 24.2907L79.0779 26.1707C79.1034 26.5311 79.1034 26.8927 79.0779 27.2532L80.8256 29.136C80.9288 29.2467 80.9933 29.3867 81.0098 29.5355C81.0262 29.6844 80.9937 29.8345 80.9169 29.9641L78.9069 33.3563C78.8302 33.4857 78.7134 33.5883 78.573 33.649C78.4329 33.7096 78.2765 33.7254 78.1266 33.694L75.5798 33.1598C75.2754 33.3605 74.9533 33.5415 74.6198 33.7011L73.8207 36.1167C73.7737 36.2591 73.6816 36.3832 73.5575 36.4714C73.4333 36.5597 73.2838 36.6071 73.1303 36.6071H69.1102C68.9566 36.6071 68.8069 36.5597 68.683 36.4714C68.5589 36.3832 68.4668 36.2591 68.4198 36.1167L67.6235 33.7025C67.2894 33.5433 66.9671 33.3616 66.6591 33.1583L64.1138 33.694C63.9638 33.7252 63.8072 33.7094 63.667 33.6484C63.5269 33.5873 63.41 33.4847 63.3336 33.3549L61.3234 29.9641C61.2467 29.8345 61.2143 29.6844 61.2307 29.5355C61.2472 29.3867 61.3116 29.2467 61.4149 29.136L63.1624 27.2532C63.1371 26.8938 63.1371 26.5329 63.1624 26.1733L61.4149 24.2907C61.3116 24.18 61.2472 24.0401 61.2307 23.8912C61.2143 23.7423 61.2467 23.5922 61.3234 23.4626L63.3336 20.0704C63.4102 19.941 63.5271 19.8384 63.6672 19.7777C63.8076 19.7171 63.964 19.7013 64.1138 19.7327L66.6591 20.2684C66.9665 20.0662 67.2886 19.8838 67.6235 19.7242L68.4212 17.31C68.468 17.168 68.5597 17.0441 68.6832 16.9561C68.8067 16.8681 68.9556 16.8202 69.1087 16.8196H73.1303ZM72.5995 18.233H69.641L68.8171 20.7304L68.2618 20.9949C67.9886 21.1251 67.7251 21.2734 67.4728 21.4387L66.9592 21.7778L64.3256 21.2237L62.8464 23.7226L64.6519 25.6703L64.6083 26.2695C64.5876 26.565 64.5876 26.8617 64.6083 27.1572L64.6519 27.7564L62.8434 29.7041L64.3242 32.203L66.9578 31.6504L67.4714 31.9881C67.7237 32.1534 67.9871 32.3016 68.2603 32.4318L68.8157 32.6963L69.641 35.1937H72.6024L73.4291 32.6949L73.9832 32.4318C74.2558 32.302 74.519 32.1538 74.7705 31.9881L75.2825 31.6504L77.9177 32.203L79.3971 29.7041L77.59 27.7564L77.6336 27.1572C77.6545 26.8611 77.6545 26.5642 77.6336 26.2681L77.59 25.6689L79.3985 23.7226L77.9177 21.2237L75.2825 21.7749L74.7705 21.4387C74.519 21.273 74.2558 21.1247 73.9832 20.9949L73.4291 20.7318L72.5995 18.233ZM71.1201 22.4733C72.2742 22.4733 73.3808 22.9199 74.1967 23.7151C75.0127 24.5102 75.4711 25.5888 75.4711 26.7133C75.4711 27.8379 75.0127 28.9165 74.1967 29.7116C73.3808 30.5068 72.2742 30.9535 71.1201 30.9535C69.9663 30.9535 68.8597 30.5068 68.0437 29.7116C67.2278 28.9165 66.7694 27.8379 66.7694 26.7133C66.7694 25.5888 67.2278 24.5102 68.0437 23.7151C68.8597 22.9199 69.9663 22.4733 71.1201 22.4733ZM71.1201 23.8865C70.351 23.8865 69.6132 24.1845 69.0692 24.7144C68.5252 25.2446 68.2196 25.9636 68.2196 26.7133C68.2196 27.4631 68.5252 28.1821 69.0692 28.7123C69.6132 29.2422 70.351 29.5402 71.1201 29.5402C71.8894 29.5402 72.6273 29.2422 73.1713 28.7123C73.7152 28.1821 74.0209 27.4631 74.0209 26.7133C74.0209 25.9636 73.7152 25.2446 73.1713 24.7144C72.6273 24.1845 71.8894 23.8865 71.1201 23.8865Z" fill="white" />
                    </svg>
                </div>
                <div>Unmatched <br> Services</div>
            </div>









        </div>

    </section>

    <section>
        <div class="px-4 sm:px-8 md:px-12 lg:px-20 py-10 md:py-12 lg:py-16">
            <div class="text-center max-w-2xl mx-auto">
                <div class="text-[#F78D1E] !text-3xl  md:!text-4xl font-medium mb-4">Frequently Asked Questions</div>
                <div class="!text-[#939393] text-lg">Your Corporate Gifting Questions, Answered</div>
            </div>



            <div class="max-w-4xl mt-8 mx-auto">
                <div class="collapse collapse-plus bg-transparent border-b border-[#5A5A5A] text-white rounded-none">
                    <input type="checkbox" name="faq-accordion" />
                    <div class="collapse-title font-semibold text-lg">Why Emerald’s Corporate Gifting Program?</div>
                    <div class="collapse-content text-base text-[#939393]">
                        <p class="mb-3">At Emerald Jewel Industry, we believe every gift is a reflection of your brand’s values. With decades of expertise in crafting exquisite silver and gold creations, Emerald transforms gifting into a meaningful expression of appreciation, trust, and prestige.</p>
                        <ul class="list-disc space-y-2 !pl-4">
                            <li><b>Customization at its Finest:</b> From intricate silver mementos to elegant gold-plated collectibles, each piece can be tailored to your brand identity.</li>
                            <li><b>Crafted by Experts:</b> Designed and manufactured in-house with world-class craftsmanship, ensuring unmatched quality and finish.</li>
                            <li><b>Wide Range of Options:</b> Choose from silver utensils, idols, décor, and premium corporate accessories—all perfect for awards, festivals, and milestones.</li>
                            <li><b>Reliable Partner:</b> With India’s largest jewelry manufacturer behind every creation, we ensure timely delivery and consistent excellence.</li>
                        </ul>
                        <p class="mt-3">Whether it’s for your employees, partners, or clients — Emerald’s Corporate Gifting adds brilliance, emotion, and lasting value to every gesture.</p>

                    </div>
                </div>
                <div class="collapse collapse-plus bg-transparent border-b border-[#5A5A5A] text-whit rounded-none">
                    <input type="checkbox" name="faq-accordion" />
                    <div class="collapse-title font-semibold text-lg">Why Emerald?</div>
                    <div class="collapse-content text-base text-[#939393]">
                        <p class="mb-3">Emerald Jewel Industry stands as one of India’s largest and most trusted manufacturers of gold and silver products — a name synonymous with craftsmanship, innovation, and excellence.</p>
                        <p class="mb-3">With over three decades of expertise, Emerald has redefined artistry in precious metals, offering a seamless blend of tradition and technology. From design to delivery, every product reflects precision, passion, and perfection.</p>
                        <ul class="list-disc list-inside space-y-2 !pl-4">
                            <li><b>Unmatched Expertise:</b> Backed by decades of experience in crafting fine jewellery, idols, and gifting articles.</li>
                            <li><b>World-Class Manufacturing:</b> State-of-the-art facilities with complete in-house design, production, and quality control.</li>
                            <li><b>Endless Possibilities:</b> From silver souvenirs to gold collectibles — we can create anything your brand envisions.</li>
                            <li><b>Trusted by Leading Brands:</b> Partnered with top corporate houses, institutions, and government bodies across India.</li>
                            <li><b>Assured Quality & Timely Delivery:</b> Every order is executed with reliability, transparency, and the hallmark of Emerald’s excellence.</li>
                        </ul>
                        <p class="mt-3">At Emerald, we don’t just make gifts — we craft experiences that reflect your brand’s prestige and strengthen every relationship.</p>

                    </div>
                </div>
                <div class="collapse collapse-plus bg-transparent border-b border-[#5A5A5A] text-white rounded-none">
                    <input type="checkbox" name="faq-accordion" />
                    <div class="collapse-title font-semibold text-lg">Are all gifts customizable?</div>
                    <div class="collapse-content text-base text-[#939393]">
                        <p class="mb-3">Yes, absolutely. Every gift from Emerald can be tailored to match your brand’s identity and occasion.</p>
                        <p class="mb-3">From engraving your logo, tagline, or personalized message to creating bespoke designs in silver or gold, our in-house design and manufacturing teams ensure your gifts stand out with exclusivity and elegance.</p>
                        <ul class="list-disc list-inside space-y-2 !pl-4">
                            <li>Design and size</li>
                            <li>Metal and finish (Silver, Gold, Electroforming, etc.)</li>
                            <li>Branding and packaging</li>
                        </ul>
                        <p class="mt-3">At Emerald, customization isn’t an option — it’s our signature. We create gifts that truly represent you.</p>

                    </div>
                </div>
                <div class="collapse collapse-plus bg-transparent border-b border-[#5A5A5A] text-white rounded-none">
                    <input type="checkbox" name="faq-accordion" />
                    <div class="collapse-title font-semibold text-lg">Is there any warranty for the customized products?</div>
                    <div class="collapse-content text-base text-[#939393]">
                        <p>We do not offer any warranty on customised products, as each piece is crafted specifically to your unique requirements. However, every item undergoes Emerald’s rigorous quality checks to ensure the highest standards of craftsmanship and finish before delivery.</p>
                        <p class="mt-2">While warranty isn’t applicable, our commitment to quality and excellence remains uncompromised.</p>

                    </div>
                </div>
                <div class="collapse collapse-plus bg-transparent border-b border-[#5A5A5A] text-white rounded-none">
                    <input type="checkbox" name="faq-accordion" />
                    <div class="collapse-title font-semibold text-lg">How do I contact the Emerald Corporate Gifting Team?</div>
                    <div class="collapse-content text-base text-[#939393]">
                        <p>You can simply click the register button, and our Corporate Gifting team will get in touch with you shortly to understand your requirements and assist you with customized solutions.</p>

                    </div>
                </div>
                <div class="collapse collapse-plus bg-transparent border-b border-[#5A5A5A] text-white rounded-none">
                    <input type="checkbox" name="faq-accordion" />
                    <div class="collapse-title font-semibold text-lg">I am confused about the right gift. What do I do?</div>
                    <div class="collapse-content text-base text-[#939393]">
                        <p class="mb-2">Don’t worry — we’re here to help. 😊</p>
                        <p>Simply click the register button, and our Corporate Gifting experts will guide you in selecting the perfect gift based on your occasion, budget, and brand preferences.</p>
                        <p class="mt-2">At Emerald, we make choosing the right gift effortless and enjoyable.</p>
                    </div>
                </div>

            </div>

        </div>
    </section>

</main>

<script type="module">
    import InfiniteMarquee from '<?php echo get_stylesheet_directory_uri(); ?>/lib/infinite-marquee/infinite-marquee.bundle.js';

    new InfiniteMarquee({
        element: '.marquee-container',
        speed: 65000,
        smoothEdges: false,
        direction: 'left',
        spaceBetween: '10px',
        duplicateCount: 2,
        // mobileSettings: {
        // 	direction: 'top',
        // 	speed: 20000
        // },
        on: {
            beforeInit: () => {
                console.log('Not Yet Initialized');
            },

            afterInit: () => {
                console.log('Initialized');
            }
        }
    });
</script>

<?php get_footer(); ?>