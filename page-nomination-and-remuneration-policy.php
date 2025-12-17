<?php

/**
 * Template Name: Nomination and Remuneration Policy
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
                <div class="grid grid-cols-1 lg:grid-cols-[300px_auto] gap-8">

                    <div>
                        <div class="text-2xl text-center font-semibold text-white lg:hidden mb-8">Policies</div>
                        <div class="bg-[#191919] rounded-2xl h-fit sticky top-40 max-w-fit mx-auto">


                            <div class="p-4 rounded-sm">
                                <a href="<?php echo site_url(); ?>/corporate-social-responsiblity-csr-policy" class="!text-[#B0B0B0] pb-2 border-b border-[#444] block">Corporate Social Responsibility Policy</a>
                                <a href="<?php echo site_url(); ?>/nomination-and-remuneration-policy" class="!text-[#F78D1E] font-semibold pt-2 block">Nomination & Renumeration Policy</a>
                            </div>
                        </div>
                    </div>




                    <div class="text-[#A3A3A3]">

                        <!-- Nomination and Remuneration Policy - HTML (uses <p> instead of <div>) -->
                        <section>
                            <h1 class="!text-md sm:!text-xl !text-white">Nomination and Remuneration Policy</h1>

                            <p>This Nomination and Remuneration Policy is being formulated in compliance with Section 178 of the Companies Act, 2013 read along with the applicable rules thereto, as amended from time to time. This policy on nomination and remuneration of Directors, Key Managerial Personnel and Senior Management has been formulated by the Nomination and Remuneration Committee (NRC or the Committee) and has been approved by the Board of Directors.</p>
                        </section>

                        <section>
                            <h2 class="!text-md sm:!text-lg !text-white">DEFINITIONS</h2>

                            <p><strong>“Remuneration”</strong> means any money or its equivalent given or passed to any person for services rendered by him and includes perquisites as defined under the Income-tax Act, 1961;</p>

                            <p><strong>“Key Managerial Personnel”</strong> means</p>
                            <ol class="!pl-4">
                                <li>the Chief Executive Officer or the Managing director or the Manager</li>
                                <li>the Company Secretary</li>
                                <li>the Whole-Time Director</li>
                                <li>the Chief Financial Officer</li>
                                <li>such other officer as may be prescribed.</li>
                            </ol>

                            <p><strong>“Senior Managerial Personnel”</strong> mean the personnel of the company who are members of its core management team excluding Board of Directors. Normally, this would comprise all members of management, of rank equivalent to General Manager and above, including all functional heads.</p>
                        </section>

                        <section>
                            <h2 class="!text-md sm:!text-lg !text-white">OBJECTIVE</h2>
                            <ol class="!pl-4">
                                <li>
                                    <p>To guide the Board in relation to appointment and removal of Directors, Key Managerial Personnel and Senior Management.</p>
                                </li>
                                <li>
                                    <p>To evaluate the performance of the members of the Board and provide necessary report to the Board for further evaluation of the Board.</p>
                                </li>
                                <li>
                                    <p>To recommend to the Board on Remuneration payable to the Directors, Key Managerial Personnel and Senior Management.</p>
                                </li>
                            </ol>
                        </section>

                        <section>
                            <h2 class="!text-md sm:!text-lg !text-white">ROLE OF THE COMMITTEE</h2>
                            <p>The role of the NRC will be the following:</p>
                            <ol class="!pl-4">
                                <li>
                                    <p>To formulate criteria for determining qualifications, positive attributes and independence of a Director.</p>
                                </li>
                                <li>
                                    <p>To formulate criteria for evaluation of Independent Directors and the Board.</p>
                                </li>
                                <li>
                                    <p>To identify persons who are qualified to become Directors and who may be appointed in Senior Management in accordance with the criteria laid down in this policy.</p>
                                </li>
                                <li>
                                    <p>To carry out evaluation of Director’s performance.</p>
                                </li>
                                <li>
                                    <p>To recommend to the Board the appointment and removal of Directors and Senior Management.</p>
                                </li>
                                <li>
                                    <p>To recommend to the Board policy relating to remuneration for Directors, Key Managerial Personnel and Senior Management.</p>
                                </li>
                                <li>
                                    <p>To devise a policy on Board diversity, composition, size.</p>
                                </li>
                                <li>
                                    <p>Succession planning for replacing Key Executives and overseeing.</p>
                                </li>
                                <li>
                                    <p>To carry out any other function as is mandated by the Board from time to time and / or enforced by any statutory notification, amendment or modification, as may be applicable.</p>
                                </li>
                                <li>
                                    <p>To perform such other functions as may be necessary or appropriate for the performance of its duties.</p>
                                </li>
                            </ol>
                        </section>

                        <section>
                            <h2 class="!text-md sm:!text-lg !text-white">APPOINTMENT AND REMOVAL OF DIRECTOR, KEY MANAGERIAL PERSONNEL AND SENIOR MANAGEMENT</h2>

                            <p>The proceedings shall be carried out in strict confidentiality, in an unbiased manner and shall ensure thorough fact finding. The Whistle Blower–Complainant, Managing Director, Audit Committee Chairman and every internal and external stakeholder involved in the process shall:</p>

                            <ol class="!pl-4">
                                <li>
                                    <p>The Committee shall identify and ascertain the integrity, qualification, expertise and experience of the person for appointment as Director, KMP or at Senior Management level and recommend his / her appointment, as per Company’s Policy.</p>
                                </li>
                                <li>
                                    <p>A person should possess adequate qualification, expertise and experience for the position he / she is considered for appointment. The Committee has authority to decide whether qualification, expertise and experience possessed by a person is sufficient/satisfactory for the position.</p>
                                </li>
                                <li>
                                    <p>The Company shall not appoint or continue the employment of any person as Whole-time Director who has attained the age of seventy years. Provided that the term of the person holding this position may be extended beyond the age of seventy years with the approval of shareholders by passing a special resolution.</p>
                                </li>
                            </ol>
                        </section>

                        <section>
                            <h2 class="!text-md sm:!text-lg !text-white">TERM / TENURE</h2>

                            <h3 class="!text-md sm:!text-lg !text-white">Managing Director / Whole-time Director</h3>
                            <p>The Company shall appoint or re-appoint any person as its Executive Chairman, Managing Director or Executive Director for a term not exceeding five years at a time. No re-appointment shall be made earlier than one year before the expiry of term.</p>

                            <h3 class="!text-md sm:!text-lg !text-white">INDEPENDENT DIRECTOR</h3>
                            <p>An Independent Director shall hold office for a term up to five consecutive years on the Board of the Company and will be eligible for re-appointment on passing of a special resolution by the Company and disclosure of such appointment in the Board's report. No Independent Director shall hold office for more than two consecutive terms of up to a maximum of five years each, but such Independent Director shall be eligible for appointment after expiry of three years of ceasing to become an Independent Director. Provided that an Independent Director shall not, during the said period of three years, be appointed in or be associated with the Company in any other capacity, either directly or indirectly.</p>

                            <p>At the time of appointment of Independent Director it should be ensured that number of Boards on which such Independent Director serves is restricted to seven listed companies as an Independent Director and three listed companies as an Independent Director in case such person is serving as a Whole-time Director of a listed company or such other number as may be prescribed under the Act.</p>

                            <p><strong>Evaluation</strong> — The Committee shall carry out evaluation of performance of Director, KMP and Senior Management Personnel yearly or at such intervals as may be considered necessary.</p>
                        </section>

                        <section>
                            <h2 class="!text-md sm:!text-lg !text-white">REMOVAL</h2>
                            <p>The Committee may recommend with reasons recorded in writing, removal of a Director, KMP or Senior Management Personnel subject to the provisions and compliance of the Companies Act, 2013, rules and regulations and the policy of the Company.</p>
                        </section>

                        <section>
                            <h2 class="!text-md sm:!text-lg !text-white">RETIREMENT</h2>
                            <p>The Director, KMP and Senior Management Personnel shall retire as per the applicable provisions of the Act and the prevailing policy of the Company. The Board will have the discretion to retain the Director, KMP, Senior Management Personnel in the same position/ remuneration or otherwise even after attaining the retirement age, for the benefit of the Company.</p>
                        </section>

                        <section>
                            <h2 class="!text-md sm:!text-lg !text-white">Policy For Remuneration to Directors / KMP / Senior Management Personnel</h2>

                            <h3 class="!text-md sm:!text-lg !text-white">i. Remuneration to Managing Director / Whole-time Directors</h3>
                            <ol class="!pl-4">
                                <li>
                                    <p>The Remuneration/ Commission etc. to be paid to Managing Director / Whole-time Directors, etc. shall be governed as per provisions of the Companies Act, 2013 and rules made there under or any other enactment for the time being in force and the approvals obtained from the Members of the Company.</p>
                                </li>
                                <li>
                                    <p>The Nomination and Remuneration Committee shall make such recommendations to the Board of Directors, as it may consider appropriate with regard to remuneration to Managing Director / Whole-time Directors.</p>
                                </li>
                            </ol>

                            <h3 class="!text-md sm:!text-lg !text-white">ii. Remuneration to Non-Executive / Independent Directors</h3>
                            <ol class="!pl-4">
                                <li>
                                    <p>The Non-Executive / Independent Directors may receive sitting fees and such other remuneration as permissible under the provisions of Companies Act, 2013 [Subject to the approval of the Board of Directors]. The amount of sitting fees shall be such as may be recommended by the Nomination and Remuneration Committee and approved by the Board of Directors.</p>
                                </li>
                                <li>
                                    <p>All the remuneration of the Non-Executive / Independent Directors (excluding remuneration for attending meetings as prescribed under Section 197 (5) of the Companies Act, 2013) shall be subject to ceiling/ limits as provided under Companies Act, 2013 and rules made there under or any other enactment for the time being in force. The amount of such remuneration shall be such as may be recommended by the Nomination and Remuneration Committee and approved by the Board of Directors or shareholders, as the case may be.</p>
                                </li>
                                <li>
                                    <p>An Independent Director shall not be eligible to get Stock Options and also shall not be eligible to participate in any share based payment schemes of the Company.</p>
                                </li>
                                <li>
                                    <p>Any remuneration paid to Non-Executive / Independent Directors for services rendered which are of professional in nature shall not be considered as part of the remuneration for the purposes of clause (ii) above if the following conditions are satisfied:</p>
                                    <ol type="a"  class="!pl-4">
                                        <li>
                                            <p>The Services are rendered by such Director in his capacity as the professional; and</p>
                                        </li>
                                        <li>
                                            <p>In the opinion of the Committee, the director possesses the requisite qualification for the practice of that profession.</p>
                                        </li>
                                    </ol>
                                </li>
                            </ol>

                            <h3 class="!text-md sm:!text-lg !text-white">iii. Remuneration to Key Managerial Personnel and Senior Management</h3>
                            <ol class="!pl-4">
                                <li>
                                    <p>The remuneration to Key Managerial Personnel and Senior Management shall consist of fixed pay and incentive pay, in compliance with the provisions of the Companies Act, 2013 and in accordance with the Company’s Policy.</p>
                                </li>
                                <li>
                                    <p>The Compensation Committee of the Company, constituted for the purpose of administering the Employee Stock Option/ Purchase Schemes, shall determine the stock options and other share based payments to be made to Key Managerial Personnel and Senior Management.</p>
                                </li>
                                <li>
                                    <p>The Fixed pay shall include monthly remuneration, employer’s contribution to Provident Fund, contribution to pension fund, pension schemes, etc. as decided from to time.</p>
                                </li>
                                <li>
                                    <p>The Incentive pay shall be decided based on the balance between performance of the Company and performance of the Key Managerial Personnel and Senior Management, to be decided annually or at such intervals as may be considered appropriate.</p>
                                </li>
                            </ol>
                        </section>

                        <section>
                            <h2 class="!text-md sm:!text-lg !text-white">IMPLEMENTATION</h2>
                            <p>The Committee may issue guidelines, procedures, formats, reporting mechanism and manuals in supplement and for better implementation of this policy as considered appropriate. The Committee may delegate any of its powers to one or more of its members.</p>
                        </section>


                    </div>

                </div>
            </div>

        </div>
    </section>



</main>

<?php get_footer(); ?>