<?php

/**
 * Template Name: Contact
 */

?>


<?php get_header(); ?>
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/src/output.css">

<style>

.absolute-footer, html,.footer-1{
  background-color: #000;
}
  .footer-wrapper {
    z-index: 100;
  }
</style>
<main class="min-h-screen bg-black text-white">

  <section class="relative px-4 sm:px-8 md:px-12 lg:px-20 py-10 md:py-12 lg:py-16 section1">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 max-lg:text-center">
      <div>
        <div class="text-white !text-3xl  md:!text-5xl font-semibold">Let’s build something <br>
          awesome <span class="text-[#F78D1E]">together</span>
        </div>

        <div class="!text-base md:!text-xl text-[#C6C6C6] mt-6">
          <div>You can always send us a message or email.</div>
          <div>We’d be happy to help you out.</div>
          <div>Support hours: <span class="text-white font-bold">9:30am to 6:10pm</span> </div>
        </div>
      </div>
      <div class="max-lg:text-center lg:text-right">
        <img width="481" height="313" src="<?php echo get_stylesheet_directory_uri(); ?>/src/banner.png" alt="">
      </div>
    </div>

    <div class="mt-10 px-4 lg:mt-16 flex flex-col sm:flex-row flex-wrap justify-between gap-4 max-w-6xl mx-auto z-10 relative">
      <div class="grid grid-cols-[40px_auto] gap-6 p-4 max-w-fit">
        <div>
          <svg xmlns="http://www.w3.org/2000/svg" class="size-10" viewBox="0 0 66 48" fill="none">
            <path d="M59.8714 0.867798H6.12857C2.73429 0.867798 0 3.64943 0 7.10249V41.6331C0 45.0862 2.73429 47.8678 6.12857 47.8678H59.8714C63.2657 47.8678 66 45.0862 66 41.6331V7.10249C66 3.64943 63.2657 0.867798 59.8714 0.867798ZM57.3257 11.0351L37.4314 27.5331C36.1114 28.5882 34.6029 29.1637 33 29.1637C31.3971 29.1637 29.8886 28.5882 28.5686 27.5331L8.67429 11.0351C7.82572 10.3637 7.73143 9.11678 8.39143 8.34943C9.05143 7.48616 10.2771 7.39025 11.0314 8.06168L31.02 24.5596C32.2457 25.5188 33.9429 25.5188 35.0743 24.5596L55.0629 8.06168C55.9114 7.39025 57.0429 7.48616 57.7029 8.34943C58.2686 9.11678 58.1743 10.3637 57.3257 11.0351Z" fill="white" />
          </svg>
        </div>

        <div>
          <div class="text-lg md:text-xl font-semibold">Shoot us an email</div>
          <div>
            <a class="!text-[#A7A7A7] font-medium text-md md:text-lg" href="emailto:info@ejindia.com">info@ejindia.com</a>
          </div>
        </div>
      </div>
      <div class="grid grid-cols-[40px_auto] gap-6 p-4 max-w-fit">
        <div>
          <svg xmlns="http://www.w3.org/2000/svg" class="size-10" viewBox="0 0 61 61" fill="none">
            <path d="M58.6038 43.8743L47.5894 37.5654C44.9587 36.0684 41.6438 36.5175 39.5054 38.6561L37.1101 41.0513C36.0407 42.1206 34.287 42.2062 33.0679 41.2224C28.1917 37.373 23.7432 32.9459 19.8935 28.0487C18.9097 26.8297 18.9953 25.0974 20.0646 24.0068L22.46 21.6115C24.5987 19.4729 25.0478 16.1581 23.5508 13.528L17.2416 2.51401C16.5572 1.3164 15.4023 0.546503 14.0549 0.375415C12.7075 0.182941 11.3816 0.632047 10.3977 1.59438L5.41457 6.5987C0.516972 11.4747 -0.552447 19.0669 2.80535 25.0338C10.7825 39.1485 21.9681 50.3335 36.0836 58.3103C38.4147 59.6149 40.9811 60.2565 43.5475 60.2565C47.5469 60.2565 51.5246 58.6954 54.5188 55.7013L59.5234 50.697C60.4858 49.756 60.9349 48.4301 60.7424 47.0614C60.5713 45.714 59.8015 44.5587 58.6038 43.8743Z" fill="white" />
          </svg>
        </div>

        <div>
          <div class="text-lg md:text-xl font-semibold">Phone Call</div>
          <div>
            <a class="!text-[#A7A7A7] font-medium text-md md:text-lg" href="tel:0422-4222200">0422-4222200</a>
          </div>
        </div>
      </div>
      <div class="group">
        <div class="grid grid-cols-[40px_auto] gap-6 border border-[#ffffff4d] p-4 rounded-2xl max-w-fit group-hover:bg-[#3DB04B]">
          <div>
            <svg xmlns="http://www.w3.org/2000/svg" class="size-10" viewBox="0 0 57 56" fill="none">
              <path d="M26.9741 0H30.4734C31.1211 0.0778082 31.7721 0.138082 32.4165 0.235616C38.6984 1.18575 44.143 3.78301 48.5354 8.44164C54.9718 15.2767 57.4925 23.3644 55.9582 32.6126C53.8485 45.3249 42.9517 54.4888 30.5184 55.4422C25.2316 55.8477 20.2385 54.7704 15.5304 52.3364C15.3085 52.231 15.0576 52.2033 14.8181 52.2575C10.0069 53.4952 5.19909 54.7426 0.394531 56V55.7808C0.465584 55.639 0.527093 55.4925 0.578647 55.3425C1.79623 50.9238 3.016 46.5063 4.20946 42.0822C4.27529 41.776 4.23267 41.4564 4.08891 41.1781C0.910714 35.3425 -0.0756226 29.1441 1.09264 22.6258C3.26039 10.5589 12.9484 2.33973 23.8474 0.438356C24.8853 0.257534 25.9297 0.144658 26.9741 0ZM7.12683 49.2734C7.38437 49.2186 7.54109 49.1912 7.69562 49.1507C10.2316 48.4931 12.7698 47.8444 15.3014 47.1715C15.4785 47.1155 15.6659 47.0996 15.85 47.125C16.0341 47.1504 16.2102 47.2164 16.3655 47.3184C21.8572 50.606 27.7259 51.5923 33.964 50.0932C46.0356 47.1868 53.6129 35.5068 51.3333 23.3731C48.8883 10.3518 35.6616 1.97918 22.7657 5.29096C8.0233 9.08712 0.884412 25.863 8.39482 39.0795C8.74113 39.6899 9.29348 40.2795 9.3691 40.9227C9.44472 41.566 9.05238 42.2838 8.8584 42.9677C8.29071 45.0411 7.72301 47.1047 7.12683 49.2734Z" fill="white" />
              <path d="M35.3597 41.4815C34.7257 41.3957 34.0657 41.3991 33.4599 41.2082C30.0482 40.1318 26.7867 38.7155 24.0007 36.2285C21.8329 34.2926 20.0208 32.0021 18.2826 29.6314C17.144 28.0795 16.1639 26.4305 15.5112 24.5692C14.2985 21.1108 14.9523 18.0546 17.242 15.3653C17.4441 15.1167 17.6905 14.915 17.9665 14.7723C18.2424 14.6296 18.5422 14.549 18.8477 14.5352C19.4525 14.5081 20.0604 14.5149 20.6651 14.5499C21.1865 14.5804 21.4419 15.0084 21.6296 15.4636C21.9622 16.2678 22.2688 17.0832 22.5837 17.8953C23.007 18.9841 23.4178 20.0774 23.8547 21.1605C24.0445 21.6326 24.0486 22.0855 23.7786 22.4967C23.2781 23.259 22.7651 24.0146 22.2229 24.742C21.6515 25.51 21.6192 25.7111 22.0801 26.5389C24.1967 30.3418 27.1141 33.1383 30.9303 34.8076C31.7301 35.1566 32.0189 35.1013 32.5601 34.392C33.1857 33.5675 33.8113 32.7385 34.4244 31.897C34.8696 31.2837 35.1094 31.1584 35.8091 31.434C36.5087 31.7095 37.1781 32.0597 37.86 32.3793C38.9288 32.8808 40.0006 33.3744 41.061 33.8928C41.8139 34.2598 41.8837 34.4575 41.8743 35.326C41.8337 39.1662 39.0758 40.8603 36.4597 41.3584C36.1031 41.4262 35.7298 41.4137 35.3711 41.4386L35.3597 41.4815Z" fill="white" />
            </svg>
          </div>

          <div>
            <div class="text-lg md:text-xl font-semibold">Whatsapp</div>
            <div>
              <a class="!text-[#A7A7A7] font-medium text-md md:text-lg group-hover:!text-white" href="https://wa.me/919791714333?text=Hi%2C%20I%20would%20like%20to%20speak%20regarding%20a%20query%20that%20I%20have!">+91 9791714333</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>



  <section class="px-4 sm:px-8 md:px-12 lg:px-20 pb-8 md:pb-12 lg:pb-16">
    <div class="bg-[#F78D1E] !text-black !py-4 !px-2 !text-lg md:!text-2xl font-semibold !text-center rounded-t-md">
      Investor Grievance Escalation Matrix
    </div>
    <div class="overflow-x-auto">
      <table class="rounded-b-md overflow-hidden border !border-[#ffffff33] whitespace-nowrap">
        <thead class=" text-md md:text-lg">
          <!-- <tr class="bg-[#F78D1E] text-black">
            <td colspan="6" class="text-center !text-xl !text-black !font-semibold">
              Investor Grievance Escalation Matrix
            </td>
          </tr> -->
          <tr class="bg-[#ffffff1f]">
            <th class="!py-4 !px-2 !text-center">Details of</th>
            <th class="!py-4 !px-2 !text-center">Contact Person</th>
            <th class="!py-4 !px-2 !text-center">Address</th>
            <th class="!py-4 !px-2 !text-center">Contact Number</th>
            <th class="!py-4 !px-2 !text-center">Email ID</th>
            <th class="!py-4 !px-2 !text-center">Working Hours</th>
          </tr>
        </thead>
        <tbody class="bg-[#ffffff4d] text-md md:text-xl">
          <tr>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">CEO</td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">Mr. K. Srinivasan</td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              230, Thiruvenkatasamy Road,<br />R.S. Puram, Coimbatore – 641002.
            </td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              <a href="tel:+919952199935" class="hover:underline">9952199935</a>
            </td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              <a href="mailto:ks@ejindia.com" class="hover:underline">ks@ejindia.com</a>
            </td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              09:30 am to 1:30 pm<br />02:30 pm to 6:10 pm
            </td>
          </tr>
          <tr>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">Compliance Officer</td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">Mr. T. Pradeep</td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              230, Thiruvenkatasamy Road,<br />R.S. Puram, Coimbatore – 641002.
            </td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              <a href="tel:+918056758444" class="hover:underline">8056758444</a>
            </td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              <a href="mailto:pradeep.t@ejindia.com" class="hover:underline">pradeep.t@ejindia.com</a>
            </td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              09:30 am to 1:30 pm<br />02:30 pm to 6:10 pm
            </td>
          </tr>
          <tr>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">Customer Care</td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">Ms. S. Pavithra Devi</td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              230, Thiruvenkatasamy Road,<br />R.S. Puram, Coimbatore – 641002.
            </td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              <a href="tel:+914224222200" class="hover:underline">0422-4222200 Extn - 146</a>
            </td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              <a href="mailto:billion.backoffice@ejindia.com" class="hover:underline">billion.backoffice@ejindia.com</a>
            </td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              09:30 am to 1:30 pm<br />02:30 pm to 6:10 pm
            </td>
          </tr>
          <tr>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">Head of Customer Care</td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">Mr. SRS. Rajesh Awasthte</td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              230, Thiruvenkatasamy Road,<br />R.S. Puram, Coimbatore – 641002.
            </td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              <a href="tel:+919952199541" class="hover:underline">9952199541</a>
            </td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              <a href="mailto:srsrajesh@ejindia.com" class="hover:underline">srsrajesh@ejindia.com</a>
            </td>
            <td class="!py-4 !px-2 !text-center !text-[#C6C6C6]">
              09:30 am to 1:30 pm<br />02:30 pm to 6:10 pm
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>






</main>
<?php get_footer(); ?>