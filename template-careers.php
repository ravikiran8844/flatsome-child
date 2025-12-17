<?php

/**
 * Template Name: Careers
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


  <section class="bg-[#1F1F1F]">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-[2fr_1fr]">
      <div class="max-md:hidden md:block">
        <img class="min-h-full w-full object-cover" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/emerald-industry.jpg')); ?>" alt="Emerald Industry Banner">
      </div>
      <div class="flex items-center justify-center">
        <div class="p-4 sm:p-8 md:p-10 w-full max-w-md mx-auto">
          <form id="profileForm">
            <div class="text-2xl font-semibold text-white mb-5">Submit your profile</div>
            <div>
              <div class="mb-4">
                <input required placeholder="Enter your full name" type="text" name="fullName" id="fullName"
                  class="border px-4 py-2 !border-[#61584D] !rounded-sm !bg-transparent !text-[#A3A3A3] w-full" />
                <div class="text-red-500 text-sm mt-1 hidden" id="error-fullName"></div>
              </div>
              <div class="mb-4">
                <input required placeholder="Contact number" type="text" name="contactNumber" id="contactNumber" maxlength="10"
                  class="border px-4 py-2 !border-[#61584D] !rounded-sm !bg-transparent !text-[#A3A3A3] w-full" />
                <div class="text-red-500 text-sm mt-1 hidden" id="error-contactNumber"></div>
              </div>
              <div class="mb-4">
                <input required placeholder="City" type="text" name="city" id="city"
                  class="border px-4 py-2 !border-[#61584D] !rounded-sm !bg-transparent !text-[#A3A3A3] w-full" />
                <div class="text-red-500 text-sm mt-1 hidden" id="error-city"></div>
              </div>
            </div>
            <div>
              <div class="text-lg font-semibold text-white mb-2">Upload Your Resume</div>
              <div>
                <div class="text-base text-[#A3A3A3] mb-2">Resume</div>
                <label for="resume"
                  class="!bg-[#3A3A3A] !text-white border-dashed border-2 !border-[#61584D] rounded-sm px-4 py-2 cursor-pointer text-center">
                  Browse
                </label>
                <input type="file" id="resume" name="resume" accept=".pdf,.jpg,.jpeg" class="sr-only" required />
                <div id="error-resume" class="text-red-500 text-sm mt-1 hidden"></div>
                <div id="fileName" class="text-[#A3A3A3] mt-2 text-sm"></div>
                <div class="flex gap-1 items-center mt-3">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4" viewBox="0 0 21 21" fill="none">
                    <path d="M10.5 0C8.4233 0 6.39323 0.615814 4.66652 1.76957C2.9398 2.92332 1.59399 4.5632 0.799269 6.48182C0.0045495 8.40045 -0.203385 10.5116 0.201759 12.5484C0.606904 14.5852 1.60693 16.4562 3.07538 17.9246C4.54383 19.3931 6.41475 20.3931 8.45155 20.7982C10.4884 21.2034 12.5996 20.9954 14.5182 20.2007C16.4368 19.406 18.0767 18.0602 19.2304 16.3335C20.3842 14.6068 21 12.5767 21 10.5C21 7.71522 19.8938 5.04451 17.9246 3.07538C15.9555 1.10625 13.2848 0 10.5 0ZM10.5373 17.313C9.36438 17.8799 7.55098 17.3922 7.86743 16.2113L9.57789 9.82776C10.1762 7.59472 8.53069 8.32691 7.79366 8.65039C8.24441 7.97277 8.86843 7.42825 9.60085 7.07342C10.7737 6.50657 12.5871 6.99423 12.2707 8.17518L10.5603 14.5587C9.9619 16.7917 11.6074 16.0595 12.3445 15.7361C11.8937 16.4137 11.2697 16.9582 10.5373 17.313ZM13.1713 4.81605C13.1157 5.02361 12.9998 5.21003 12.8382 5.35172C12.6767 5.49341 12.4767 5.58401 12.2637 5.61206C12.0506 5.64012 11.834 5.60436 11.6413 5.50932C11.4486 5.41428 11.2883 5.26422 11.1809 5.07812C11.0734 4.89202 11.0236 4.67824 11.0376 4.46381C11.0517 4.24938 11.129 4.04393 11.2598 3.87344C11.3906 3.70296 11.5691 3.57509 11.7726 3.50601C11.976 3.43693 12.1954 3.42975 12.403 3.48536C12.6813 3.55995 12.9187 3.74204 13.0627 3.99159C13.2068 4.24114 13.2459 4.5377 13.1713 4.81605Z" fill="white" />
                  </svg>
                  JPG and PDF files up to 5MB
                </div>
              </div>
            </div>
            <div class="mt-5">
              <button id="submitBtn" type="submit"
                class="!bg-[#F78D1E] !rounded-sm !text-black font-semibold px-4 block text-center cursor-pointer py-2 w-full flex items-center justify-center gap-2">
                <span id="btnText">SUBMIT</span>
                <svg id="loader" class="animate-spin h-5 w-5 text-black hidden" xmlns="http://www.w3.org/2000/svg"
                  fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
              </button>
              <div id="formMessage" class="text-sm mt-3 hidden"></div>
            </div>
          </form>
        </div>
      </div>



      <script>
  const contactInput = document.getElementById("contactNumber");
  const resumeInput = document.getElementById("resume");
  const fileNameDiv = document.getElementById("fileName");
  const submitBtn = document.getElementById("submitBtn");
  const btnText = document.getElementById("btnText");
  const loader = document.getElementById("loader");
  const formMessage = document.getElementById("formMessage");

  // Allow only digits & max 10 for contact number
  contactInput.addEventListener("input", function () {
    this.value = this.value.replace(/\D/g, "");
    if (this.value.length > 10) this.value = this.value.slice(0, 10);
    hideError('contactNumber');
  });

  // Show file name on upload
  resumeInput.addEventListener("change", function () {
    if (this.files.length > 0) {
      fileNameDiv.textContent = this.files[0].name;
      hideError('resume');
    } else {
      fileNameDiv.textContent = "";
    }
  });

  // Utility: Show/hide errors
  function showError(field, msg) {
    const errorDiv = document.getElementById('error-' + field);
    if (errorDiv) {
      errorDiv.textContent = msg;
      errorDiv.classList.remove('hidden');
    }
  }
  function hideError(field) {
    const errorDiv = document.getElementById('error-' + field);
    if (errorDiv) errorDiv.classList.add('hidden');
  }

  // On input fields, hide error on typing
  ['fullName', 'contactNumber', 'city'].forEach(id => {
    document.getElementById(id).addEventListener('input', function () {
      hideError(id);
    });
  });

  // Helper: show form message
  function showFormMessage(message, success = true) {
    formMessage.textContent = message;
    formMessage.classList.remove('hidden');
    formMessage.className = success
      ? "text-green-500 text-sm mt-3"
      : "text-red-500 text-sm mt-3";
  }

  // Loader toggle
  function toggleLoader(show) {
    if (show) {
      loader.classList.remove("hidden");
      btnText.textContent = "Submitting...";
      submitBtn.disabled = true;
    } else {
      loader.classList.add("hidden");
      btnText.textContent = "SUBMIT";
      submitBtn.disabled = false;
    }
  }

  // Form submit handler
  document.getElementById('profileForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    let valid = true;

    const fullName = document.getElementById('fullName');
    const contactNumber = document.getElementById('contactNumber');
    const city = document.getElementById('city');

    // Validate text fields
    if (!fullName.value.trim()) {
      showError('fullName', 'Full name is required');
      valid = false;
    }
    if (!contactNumber.value.trim()) {
      showError('contactNumber', 'Contact number is required');
      valid = false;
    } else if (contactNumber.value.length !== 10) {
      showError('contactNumber', 'Contact number must be 10 digits');
      valid = false;
    }
    if (!city.value.trim()) {
      showError('city', 'City is required');
      valid = false;
    }

    // Validate file
    if (!resumeInput.files.length) {
      showError('resume', 'Resume is required');
      valid = false;
    } else {
      const file = resumeInput.files[0];
      const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg'];
      if (!allowedTypes.includes(file.type) || file.size > 5 * 1024 * 1024) {
        showError('resume', 'Invalid file type or file too large (max 5MB, JPG or PDF)');
        valid = false;
      }
    }

    if (!valid) return;

    // Show loader
    toggleLoader(true);
    formMessage.classList.add("hidden");

    // Prepare and send form data
    const formData = new FormData();
    formData.append('fullName', fullName.value.trim());
    formData.append('contactNumber', contactNumber.value.trim());
    formData.append('city', city.value.trim());
    formData.append('resume', resumeInput.files[0]);
    try {
  const response = await fetch("https://jewelone.in/api/careers/ejindia/new", {
    method: "POST",
    body: formData
  });

  if (!response.ok) throw new Error("Network response was not ok");

  const result = await response.json();

  if (result.success) {
    this.reset();
    fileNameDiv.textContent = '';
    showFormMessage( "Profile submitted successfully!", true);
  } else {
    showFormMessage("Submission failed! Please try again", false);
  }
} catch (err) {
  console.error("Submit error:", err);
  showFormMessage("Server error! Please try again later", false);
} finally {
  toggleLoader(false);
}



    
  });

      </script>


    </div>

  </section>

  <section class="why-join-us">
    <div class="px-4 sm:px-8 md:px-12 lg:px-20 py-10 md:py-12 lg:py-16">
      <h1 class="!text-white !text-3xl md:!text-4xl text-center font-semibold !mb-10">Why to join with us</h1>


      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">

        <div class="item">
          <div class="text-center grid grid-cols-1 gap-4 place-content-center max-w-sm mx-auto">
            <div>
              <img class="size-14 object-contain" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/icon-1.png')); ?>" alt="A Legacy of Excellence">
            </div>
            <div class="text-xl text-white">A Legacy of Excellence</div>
            <div class="text-[#A3A3A3] text-base">Be a part of a trusted brand with decades of experience in creating memorable customer experiences for more than 8 lakh+ customers</div>
          </div>
        </div>

        <div class="item">
          <div class="text-center grid grid-cols-1 gap-4 place-content-center max-w-sm mx-auto">
            <div>
              <img class="size-14 object-contain" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/icon-2.png')); ?>" alt="Innovative Work Environment">
            </div>
            <div class="text-xl text-white">Innovative Work Environment</div>
            <div class="text-[#A3A3A3] text-base">Work in a dynamic, creative environment that fosters innovation, encouraging fresh ideas and rewarding out-of-the-box thinking.</div>
          </div>
        </div>




        <div class="item">
          <div class="text-center grid grid-cols-1 gap-4 place-content-center max-w-sm mx-auto">
            <div>
              <img class="size-14 object-contain" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/icon-3.png')); ?>" alt="Opportunities for Growth">
            </div>
            <div class="text-xl text-white">Opportunities for Growth</div>
            <div class="text-[#A3A3A3] text-base">Unlock your potential with structured career paths, skill development programs, and learning opportunities from industry leaders.

            </div>
          </div>
        </div>



        <div class="item">
          <div class="text-center grid grid-cols-1 gap-4 place-content-center max-w-sm mx-auto">
            <div>
              <img class="size-14 object-contain" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/icon-4.png')); ?>" alt="Celebrating Creativity">
            </div>
            <div class="text-xl text-white">Celebrating Creativity</div>
            <div class="text-[#A3A3A3] text-base">Join a team that values individuality and leadership while providing a platform for creative minds to thrive.</div>
          </div>
        </div>




        <div class="item">
          <div class="text-center grid grid-cols-1 gap-4 place-content-center max-w-sm mx-auto">
            <div>
              <img class="size-14 object-contain" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/icon-5.png')); ?>" alt="Employee-Centric Culture">
            </div>
            <div class="text-xl text-white">Employee-Centric Culture</div>
            <div class="text-[#A3A3A3] text-base">Experience a supportive and inclusive workplace that prioritises employee well-being, work-life balance, and a sense of belonging.</div>
          </div>
        </div>




        <div class="item">
          <div class="text-center grid grid-cols-1 gap-4 place-content-center max-w-sm mx-auto">
            <div>
              <img class="size-14 object-contain" src="<?php echo esc_url(site_url('/wp-content/uploads/2025/09/icon-6.png')); ?>" alt="Impactful Contributions">
            </div>
            <div class="text-xl text-white">Impactful Contributions</div>
            <div class="text-[#A3A3A3] text-base">Be part of a journey where your work contributes to empowering customers, celebrating life’s moments, and leaving a sparkling legacy.</div>
          </div>
        </div>







      </div>
    </div>
  </section>




</main>

<?php get_footer(); ?>