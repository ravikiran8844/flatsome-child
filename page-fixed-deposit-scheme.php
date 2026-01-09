<?php

/**
 * Template Name: Fixed Deposit Scheme
 */

?>

<?php get_header(); ?>
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/src/output.css">

<style>
    .absolute-footer,
    html,
    .footer-1 {
        background-color: #000;
    }

    .footer-wrapper {
        z-index: 100;
    }

    input {
        margin-bottom: 0px !important;
    }
</style>
<main class="min-h-screen bg-black text-white">

    <section>
        <div class="px-4 sm:px-8 md:px-12 lg:px-20 py-10 md:py-12 lg:py-16">
            <div class="text-center max-w-2xl mx-auto">
                <div class="text-[#F78D1E] !text-3xl  md:!text-5xl font-medium mb-4">Investors</div>
                <div class="!text-[#939393] text-lg">Experience the breadth and depth of the Emerald, with the professional services, infrastructure, support, and security that a large business needs.</div>
            </div>

            <?php $currentPagePath = get_page_uri(); ?>

             <div class="max-md:mt-6 md:mt-8 max-w-fit mx-auto  flex flex-wrap justify-center gap-3 sm:gap-4 max-md:!text-xs md:!text-base md:border border-[#747474] rounded-full sm:p-2">
                <a href="<?php echo site_url(); ?>/investors/fixed-deposit-scheme" class="px-4 rounded-full py-2 <?php echo ($currentPagePath === 'investors/fixed-deposit-scheme') ? '!bg-[#F78D1E] !text-black !font-semibold' : '!text-white !bg-[#262626]'; ?>">
                    Fixed Deposit Scheme
                </a>
                <a href="<?php echo site_url(); ?>/investors/annual-return" class="px-4 rounded-full py-2 <?php echo ($currentPagePath === 'investors/annual-return') ? '!bg-[#F78D1E] !text-black !font-semibold' : '!text-white !bg-[#262626]'; ?>">
                    Annual Return
                </a>
                
                <a href="<?php echo site_url(); ?>/investors/investor-policy" class="px-4 rounded-full py-2 <?php echo ($currentPagePath === 'investors/investor-policy' || $currentPagePath === 'nomination-and-remuneration-policy' || $currentPagePath === 'corporate-social-responsiblity-csr-policy') ? '!bg-[#F78D1E] !text-black !font-semibold' : '!text-white !bg-[#262626]'; ?>">
                    Policies
                </a>
            </div>


            <div class="mt-8 lg:mt-14">
                <div class="text-2xl text-center font-semibold text-white mb-8">Fixed Deposit Scheme</div>

                <div class="max-w-4xl mx-auto">
                   <table class="borderless-table">

                        <tbody>
                        <tr>
                                <td>Emerald Fixed Deposit Scheme</td>
                                <td><a href="https://www.ejindia.com/wp-content/uploads/2025/12/emerald-fixed-deposit-schemes.pdf" download>   <svg xmlns="http://www.w3.org/2000/svg" class="h-4" viewBox="0 0 19 22" fill="none">
                                            <path d="M18.4372 9.30007L17.089 7.95192L10.168 14.8824V0.0811768H8.26919V14.8824L1.34815 7.95192L0 9.30007L9.21874 18.5091L18.4372 9.30007Z" fill="#F78D1E" />
                                            <path d="M0.671875 20.02H17.7611V21.9188H0.671875V20.02Z" fill="#F78D1E" />
                                        </svg> <span>Download</span></a></td>
                            </tr>

                            <tr>
                                <td>Fixed Deposit Application Form</td>
                                <td><a href="https://www.ejindia.com/fd-download">   <svg xmlns="http://www.w3.org/2000/svg" class="h-4" viewBox="0 0 19 22" fill="none">
                                            <path d="M18.4372 9.30007L17.089 7.95192L10.168 14.8824V0.0811768H8.26919V14.8824L1.34815 7.95192L0 9.30007L9.21874 18.5091L18.4372 9.30007Z" fill="#F78D1E" />
                                            <path d="M0.671875 20.02H17.7611V21.9188H0.671875V20.02Z" fill="#F78D1E" />
                                        </svg> <span>Download</span></a></td>
                            </tr>
                            <tr>
                                <td>Form 15 G</td>
                                <td><a href="https://www.ejindia.com/wp-content/uploads/2022/12/Form-15G.pdf" download>   <svg xmlns="http://www.w3.org/2000/svg" class="h-4" viewBox="0 0 19 22" fill="none">
                                            <path d="M18.4372 9.30007L17.089 7.95192L10.168 14.8824V0.0811768H8.26919V14.8824L1.34815 7.95192L0 9.30007L9.21874 18.5091L18.4372 9.30007Z" fill="#F78D1E" />
                                            <path d="M0.671875 20.02H17.7611V21.9188H0.671875V20.02Z" fill="#F78D1E" />
                                        </svg> <span>Download</span></a></td>
                            </tr>
                            <tr>
                                <td>Form 15 H</td>
                                <td><a href="https://www.ejindia.com/wp-content/uploads/2022/12/Form-15H.pdf" download>   <svg xmlns="http://www.w3.org/2000/svg" class="h-4" viewBox="0 0 19 22" fill="none">
                                            <path d="M18.4372 9.30007L17.089 7.95192L10.168 14.8824V0.0811768H8.26919V14.8824L1.34815 7.95192L0 9.30007L9.21874 18.5091L18.4372 9.30007Z" fill="#F78D1E" />
                                            <path d="M0.671875 20.02H17.7611V21.9188H0.671875V20.02Z" fill="#F78D1E" />
                                        </svg> <span>Download</span></a></td>
                            </tr>
                            <tr>
                                <td>DPT-1 (Circular in the Form of Advertisement) – Business Line (English) – Dated 14.12.2025</td>
                                <td><a href="https://www.ejindia.com/wp-content/uploads/2025/12/dpt-1-circular-in-the-form-of-advertisement-in-english-newspaper-_business-line-dated-14-12-2025.pdf" download>   <svg xmlns="http://www.w3.org/2000/svg" class="h-4" viewBox="0 0 19 22" fill="none">
                                            <path d="M18.4372 9.30007L17.089 7.95192L10.168 14.8824V0.0811768H8.26919V14.8824L1.34815 7.95192L0 9.30007L9.21874 18.5091L18.4372 9.30007Z" fill="#F78D1E" />
                                            <path d="M0.671875 20.02H17.7611V21.9188H0.671875V20.02Z" fill="#F78D1E" />
                                        </svg> <span>Download</span></a></td>
                            </tr>
                            <tr>
                                <td>DPT-1 (Circular in the Form of Advertisement) – Hindu Tamil Thisai (Tamil) – Dated 14.12.2025</td>
                                <td><a href="https://www.ejindia.com/wp-content/uploads/2025/12/dpt-1-circular-in-the-form-of-advertisement-in-tamil-newspaper-_hindu-dated-14-12-2025.pdf" download>   <svg xmlns="http://www.w3.org/2000/svg" class="h-4" viewBox="0 0 19 22" fill="none">
                                            <path d="M18.4372 9.30007L17.089 7.95192L10.168 14.8824V0.0811768H8.26919V14.8824L1.34815 7.95192L0 9.30007L9.21874 18.5091L18.4372 9.30007Z" fill="#F78D1E" />
                                            <path d="M0.671875 20.02H17.7611V21.9188H0.671875V20.02Z" fill="#F78D1E" />
                                        </svg> <span>Download</span></a></td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </section>



</main>

<?php get_footer(); ?>