<?php

/**
 * Template Name: Investor Policy
 */

?>

<?php get_header(); ?>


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

                <a href="<?php echo site_url(); ?>/investors/investor-policy" class="px-4 rounded-full py-2 <?php echo ($currentPagePath === 'investors/investor-policy') ? '!bg-[#F78D1E] !text-black !font-semibold' : '!text-white !bg-[#262626]'; ?>">
                    Policies
                </a>
            </div>



            <div class="mt-8 lg:mt-14">
                <div class="text-2xl text-center font-semibold text-white mb-8">Policies</div>

                <div class="max-w-4xl mx-auto">
                    <table class="borderless-table">

                        <tbody>

                            <tr>
                                <td>Corporate Social Responsibility Policy</td>
                                <td>

                                    <div x-data="{ open: false }">
                                        <!-- Trigger button -->
                                        <button
                                            @click="open = true"
                                            class="!text-[#F78D1E] !ms-auto !p-0 !mb-0 !text-md font-medium text-center flex gap-2 items-center">
                                            <span>View Policy</span>
                                            </a></button>
                                        </button>

                                        <!-- Modal -->
                                        <div
                                            x-cloak
                                            x-show="open"
                                            x-transition
                                            class="fixed inset-0 !z-[9999] grid place-content-center bg-black/50 p-4 custom-popup"
                                            role="dialog"
                                            aria-modal="true">
                                            <div
                                                class="w-full max-w-5xl !bg-[#151515] max-sm:h-[500px] lg:h-[650px] overflow-hidden border border-[#ABABAB] rounded-2xl"
                                                @click.away="open = false">
                                                <div class="flex items-start justify-between !py-4">
                                                    <h2 class="!text-[#F78D1E] !mb-0 !text-2xl  font-medium text-center">CORPORATE SOCIAL RESPONSIBILTY (CSR) POLICY
                                                    </h2>

                                                    <!-- Close Button -->
                                                    <button
                                                        type="button"
                                                        @click="open = false"
                                                        class="-me-4 -mt-4 !mb-0 rounded-full p-2 text-gray-400 transition-colors hover:bg-gray-50 hover:text-gray-600 focus:outline-none dark:text-gray-500 dark:hover:bg-gray-800 dark:hover:text-gray-300"
                                                        aria-label="Close">
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            class="size-5"
                                                            fill="none"
                                                            viewBox="0 0 24 24"
                                                            stroke="currentColor">
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>
                                                </div>

                                                <section class="overflow-y-auto max-h-full scrollbar-hide">
                                                    <div class="px-8 !pb-32">


                                                        <div class="text-[#A3A3A3]">
                                                            <p class="text-md sm:text-base"><strong>EMERALD JEWEL INDUSTRY INDIA LIMITED</strong></p>
                                                            <p class="text-md sm:text-xl text-white"><strong>CORPORATE SOCIAL RESPONSIBILTY (CSR) POLICY</strong></p>
                                                            <p class="text-md sm:text-lg text-white"><strong>PREAMBLE:</strong></p>
                                                            <p>Socially responsible business practice is an integral part of an organization’s effort at ensuring good Corporate Governance. Corporate Social Responsibility (CSR) is therefore a tool through which an organization reflects and pledges its commitment to support and participate in community building efforts.</p>
                                                            <p>The Government of India has vide section 135 of the Companies Act, 2013 (the Act) and the Companies (Corporate Social Responsibility Policy) Rules, 2014 (the Rules) has brought out CSR guidelines to be adhered to by certain class of companies.</p>
                                                            <p>As an organization, Emerald Jewel Industry India Limited is covered by these rules. In this regard it has to be noted that EJIIL since inception has been in the vanguard of society welfare and development through numerous initiatives undertaken on a regular basis.</p>
                                                            <p>Considering the new statutory requirement EJIIL has framed a CSR policy that is reflective of its long-held beliefs and commitment towards community development. The CSR Policy of EJIIL contains principles that will guide future CSR projects / Programmes / activities, such as prescribing the budgetary limits, scope of CSR activities, the geography within which the activities are to be carried out, procedure for sanction of funds, procedure for obtaining Board approval, monitoring mechanism for projects, programmes and activities etc.</p>
                                                            <p class="text-md sm:text-lg text-white"><strong>DEFINITIONS:</strong></p>
                                                            <ol class="list-decimal !pl-4">
                                                                <li><strong> CSR Committee:</strong>means a Committee of Board of Directors, consisting of three Directors at least one of whom shall be an independent Director, duly constituted by the Board of Directors of the Company. The CSR Committee shall be headed by a Chairman duly elected as per the provisions of the Act.</li>
                                                                <li><strong>Net profit</strong>: means profit calculated as per section 198 of the Companies Act, 2013 and shown in the audited annual financial statements of the company but does not include profit earned through overseas operations, either by a separate company or otherwise, and dividend received from other companies in India.</li>
                                                                <li><strong> CSR expenditure</strong>: means any amount spent by the Company within the territory of India, in any financial year for the projects / programmes / activities covered under items listed in Schedule VII of the Act.</li>
                                                            </ol>
                                                            <p class="text-md sm:text-lg text-white"><strong>SCOPE</strong></p>
                                                            <p>Scope of CSR policy is to lay down the guiding principles to enable the CSR Committee and the Board of Directors to determine the amount of money to be earmarked for the CSR Expenditure in any financial year, the projects / programmes / activities for which the amount has to be spent and allocation of funds among various heads of CSR expenditure the geographical areas where the CSR activities are to be undertaken, priority for certain CSR activities over other CSR activities, timing of the expenditure, periodicity of reporting and to undertake any other activity required for due compliance of the provisions of the Act and the Rules.</p>
                                                            <p class="text-md sm:text-lg text-white"><strong>CSR ACTIVITIES TO BE COVERED</strong></p>
                                                            <p>CSR activity to be undertaken shall be one or more of the projects / programmes /activities specified under the Schedule VII of the Act. The CSR committee may recommend to the company the nature of the CSR activity to be undertaken for each financial year. The CSR committee is at liberty to identify the projects / programmes /activities based on the needs of the society. The Administration Department / Public Relations Department / Unit Heads of the Company may submit to the Chairman of the CSR Committee the nature of CSR activities to be pursued from time to time based on the requirements of the area in which the factories / establishments of the Company are situated.</p>
                                                            <p class="text-md sm:text-lg text-white"><strong>PERMITTED CSR ACTIVITIES</strong></p>
                                                            <p>(i) Eradicating hunger, poverty and malnutrition, promoting healthcare including preventive healthcare and sanitation and making available safe drinking water;</p>
                                                            <p>(ii) Promoting education, including special education and employment enhancing  vocation skills specially among children, women, elderly, and the differently abled and livelihood enhancement projects;</p>
                                                            <p>(iii) Promoting gender equality, empowering women, setting up homes and hostels for women and orphans; setting up old age homes, day care centers and such other facilities for senior citizens and measures for reducing inequalities faced by socially and economically backward groups;</p>
                                                            <p>(iv) Ensuring environmental sustainability, ecological balance, protection of flora and fauna, animal welfare, agroforestry, conservation of natural resources and maintaining quality of soil, air and water;</p>
                                                            <p>(v) Protection of national heritage, art and culture including restoration of buildings and sites of historical importance and works of art; setting up public libraries; promotion and development of traditional arts and handicrafts;</p>
                                                            <p>(vi) Measures for the benefit of armed forces veterans, war widows and their dependents;</p>
                                                            <p> (vii) Training to promote rural sports, nationally recognized sports, para-olympic sports and Olympic sports;</p>
                                                            <p>(viii) Contribution to the Prime Minister’s National Relief Fund or any other fund set up by the Central Government for socio-economic development and relief and welfare of the Scheduled Castes, the Scheduled Tribes, other backward classes, minorities and women;</p>
                                                            <p>(ix) Contributions or funds provided to technology incubators located within academic institutions which are approved by the Central Government;</p>
                                                            <p>(x) Rural development projects.</p>
                                                            <p>(xi) Any other activity as may be prescribed by the Government from time to time.</p>
                                                            <p class="text-md sm:text-lg text-white"><strong>GEOGRAPHICAL AREA</strong></p>
                                                            <p>EJIIL may undertake CSR activities anywhere in India; however preference may be accorded for the geographical locations (district, city / town or village) where the Company’s operations are located.</p>
                                                            <p class="text-md sm:text-lg text-white"><strong>AMOUNT TO BE SPENT</strong></p>
                                                            <p>During every financial year the CSR Committee shall arrange to spend for the specified CSR activities, an amount which is not less than 2 % of the average net profits of the immediately preceding three financial years. However in any financial year, for any reasons, the company is unable to spend an amount as stated above, shall provide suitable explanation stating the reasons therefor to the Board of Directors and the Board shall include the same in the Directors ’ Report of the Company.</p>
                                                            <p class="text-md sm:text-lg text-white"><strong>CSR EXPENDITURE BUDGET</strong></p>
                                                            <p>A CSR expenditure budget (budget) for every financial year shall be prepared and submitted to the CSR committee for recommendation. The budget shall provide details as to the proposed activity wise expenditure and the time of expenditure spread over the financial year. The CSR Committee after deliberations may recommend with or without modification to the Board of Directors for their approval. Then the company shall allocate funds as per the Board’s approval.</p>
                                                            <p class="text-md sm:text-lg text-white"><strong>METHOD OF CSR EXPENDITURE</strong></p>
                                                            <p>The Company may undertake the CSR activities directly by itself and by Krisha Charitable Trust or by contributing to external agencies / Implementing Agencies, like established Charitable Trusts of long standing reputation or partly by it and partly through such Trusts as may be recommended by the CSR Committee and approved by the Board.</p>
                                                            <p>Where contributions are made to an external Trust, the company shall obtain a Fund Utilization Certificate duly certified by an independent Chartered Accountant and submitted to the CSR Committee. For ongoing projects, extending beyond the financial year, interim status report on the progress of the project duly certified by an independent Chartered Accountant shall be obtained.</p>
                                                            <p class="text-md sm:text-lg text-white"><strong>MONITORING CSR ACTIVITIES</strong></p>
                                                            <p>The CSR Committee shall meet at reasonable intervals and review the progress on the CSR activities. The Committee shall take steps to check whether the activities are progressing as per guidelines of the CSR policy and the Act/Rules and shall initiate corrective actions wherever necessary.</p>
                                                            <p class="text-md sm:text-lg text-white"><strong>CSR REPORTING</strong></p>
                                                            <p>The Company shall submit to the CSR Committee the details of projects / programmes / activities undertaken periodically at  reasonable intervals. The CSR committee shall forward a report on CSR projects / programmes / activities of the Company to the Board of Directors once in a year. The Board shall provide a report in the prescribed format on CSR activities of the Company in its Report to shareholders every year.</p>
                                                            <p class="text-md sm:text-lg text-white"><strong>POLICY OPERATION AND REVIEW</strong></p>
                                                            <p>The CSR policy when approved by the Board is final and will come into operation with immediate effect. However the Board may on the recommendation of the CSR Committee may review and modify /change the policy in accordance with the changes, amendments and modifications in the Act /Rules and in line with the changing requirements of the Company.</p>
                                                            <div class="mt-10 text-white text-xl"><strong><b>COMPOSITION OF THE CSR COMMITTEE</b></strong></div>

                                                            <div class="mt-5 overflow-auto">
                                                                <table class="rk-table">
                                                                    <thead>
                                                                        <tr>
                                                                            <td></td>
                                                                            <td>Name of Director</td>
                                                                            <td>Designation / Nature of Directorship</td>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>

                                                                        <tr>
                                                                            <td class="text-center">1</td>
                                                                            <td>Mrs. R. Renukadevi</td>
                                                                            <td>Non-Executive, Independent Director and Chairman of the Committee</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="text-center">2</td>
                                                                            <td>Mr. K. Srinivasan</td>
                                                                            <td>Chairman and Managing Director</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="text-center">3</td>
                                                                            <td>Mrs. Shakthi Srinivasan</td>
                                                                            <td>Joint Managing Director</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>4</td>
                                                                            <td>Mr. Dhiaan Shakthi Srinivasan</td>
                                                                            <td>Whole Time Director</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>5</td>
                                                                            <td>Mr. S. Nishtashri</td>
                                                                            <td>Whole Time Director</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>

                                                            </div>

                                                        </div>


                                                    </div>
                                                </section>
                                            </div>
                                        </div>
                                    </div>




                                </td>
                            </tr>
                            <tr>
                                <td>Nomination & Renumeration Policy</td>
                                <td>
                                    <div x-data="{ open: false }">
                                        <!-- Trigger button -->
                                        <button
                                            @click="open = true"
                                            class="!text-[#F78D1E] !ms-auto !p-0 !mb-0 !text-md font-medium text-center flex gap-2 items-center">
                                            <span>View Policy</span>
                                            </a></button>
                                        </button>

                                        <!-- Modal -->
                                        <div
                                            x-cloak
                                            x-show="open"
                                            x-transition
                                            class="fixed inset-0 !z-[9999] grid place-content-center bg-black/50 p-4 custom-popup"
                                            role="dialog"
                                            aria-modal="true">
                                            <div
                                                class="w-full max-w-5xl !bg-[#151515] max-sm:h-[500px] lg:h-[650px] overflow-hidden border border-[#ABABAB] rounded-2xl"
                                                @click.away="open = false">
                                                <div class="flex items-start justify-between !py-4">
                                                    <h2 class="!text-[#F78D1E] !mb-0 !text-2xl  font-medium text-center">Nomination and Remuneration Policy
                                                    </h2>

                                                    <!-- Close Button -->
                                                    <button
                                                        type="button"
                                                        @click="open = false"
                                                        class="-me-4 -mt-4 !mb-0 rounded-full p-2 text-gray-400 transition-colors hover:bg-gray-50 hover:text-gray-600 focus:outline-none dark:text-gray-500 dark:hover:bg-gray-800 dark:hover:text-gray-300"
                                                        aria-label="Close">
                                                        <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            class="size-5"
                                                            fill="none"
                                                            viewBox="0 0 24 24"
                                                            stroke="currentColor">
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>
                                                </div>

                                                <section class="overflow-y-auto max-h-full scrollbar-hide">
                                                    <div class="px-8 !pb-32">

                                                        <div class="text-[#A3A3A3]">

                                                            <!-- Nomination and Remuneration Policy - HTML (uses <p> instead of <div>) -->
                                                            <section>
                                                                <!-- <h1 class="!text-md sm:!text-xl !text-white">Nomination and Remuneration Policy</h1> -->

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
                                                                        <ol type="a" class="!pl-4">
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
                                                </section>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </section>



</main>

<?php get_footer(); ?>