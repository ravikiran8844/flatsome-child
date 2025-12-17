<?php

/**
 * The template for displaying the footer.
 *
 * @package          Flatsome\Templates
 * @flatsome-version 3.16.0
 */

global $flatsome_opt;
?>

</main>



<footer class="bg-black !border-0 text-white" x-data="{ privacyOpen: false }">
	<section class="max-lg:!hidden lg:block">
		<div class="flex flex-col justify-center items-center py-20 footer-tabs !relative">
			<!-- <div class="relative border border-[#382F25] flex items-center bg-[#322311] rounded-full px-6 py-4 z-9">

       
        <div class="flex space-x-6 pr-24">
          <a href="<?php echo site_url(); ?>/diamond" class="!bg-[#ffffff1a] !text-white px-4 py-2 rounded-full !text-lg">Platinum</a>
          <a href="<?php echo site_url(); ?>/silver" class="!bg-[#ffffff1a] !text-white px-4 py-2 rounded-full !text-lg">Silver</a>
        </div>


        <div class="absolute left-1/2 transform -translate-x-1/2 w-36 h-36 rounded-full flex items-center justify-center bg-[#322311] border-t border-b border-[#382F25] z-50">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-26 p-2" viewBox="0 0 135 135" fill="none">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M75.3343 65.7951C74.0438 69.1075 72.2511 72.2025 70.0189 74.9717C71.4097 76.4292 72.9371 77.7506 74.5802 78.9177C75.5024 79.531 76.4605 80.0887 77.4494 80.5879C82.841 83.1652 88.86 84.1461 94.7932 83.4143C93.825 80.4121 92.2822 77.6259 90.2503 75.2103C86.39 70.6045 81.1692 67.3347 75.3343 65.8685M20.1578 24.7753C20.8751 24.2614 21.6292 23.7842 22.3833 23.3254C26.5125 20.8637 31.0922 19.2484 35.8545 18.574C40.6168 17.8996 45.4661 18.1797 50.1186 19.3978C57.0467 21.288 63.2721 25.1531 68.0326 30.5199C69.0431 29.6995 70.106 28.9454 71.2144 28.2624C76.2221 25.1158 82.0769 23.5783 87.9881 23.8576C91.9171 24.1311 95.7148 25.3831 99.0339 27.4992C102.353 29.6153 105.087 32.528 106.987 35.9708C109.611 40.6583 110.429 46.1409 109.286 51.3877C108.797 53.5214 107.849 55.5239 106.509 57.2571C105.169 58.9902 103.469 60.4129 101.525 61.427C97.9821 63.2037 93.9024 63.5964 90.0848 62.5282C88.2019 62.0713 86.4786 61.113 85.0988 59.7554C83.7189 58.3978 82.7342 56.692 82.2497 54.8197C81.8216 53.2505 81.8191 51.5959 82.2424 50.0254C82.6658 48.4548 83.4998 47.0248 84.6591 45.8817C85.6584 45.0318 86.8588 44.4508 88.1464 44.1938C89.4339 43.9368 90.7659 44.0124 92.0159 44.4134L93.8552 44.9089L92.862 48.5796L91.0228 48.0841C90.3732 47.8423 89.6715 47.7744 88.9875 47.8871C88.3035 47.9998 87.6609 48.2892 87.1236 48.7264C86.4497 49.4317 85.9755 50.3028 85.7493 51.2508C85.5231 52.1988 85.5531 53.1897 85.8362 54.1223C86.1634 55.3517 86.8213 56.4685 87.7387 57.3516C88.6562 58.2347 89.7982 58.8507 91.0412 59.1328C93.9588 59.9557 97.0788 59.6679 99.7958 58.3252C101.261 57.5513 102.541 56.4697 103.548 55.1548C104.554 53.84 105.263 52.3231 105.626 50.7086C106.568 46.3322 105.875 41.7632 103.677 37.8612C102.108 34.9443 99.8278 32.4687 97.0473 30.6628C94.2668 28.8569 91.0754 27.7789 87.7674 27.5283C82.6232 27.284 77.5274 28.6161 73.164 31.3458C72.1975 31.9477 71.2699 32.6097 70.3868 33.328C75.4233 39.7466 77.9761 47.76 77.5781 55.9026C77.4319 58.0504 77.0684 60.178 76.493 62.2528C82.9697 63.9508 88.7555 67.6202 93.0459 72.751C95.4882 75.6934 97.3143 79.0946 98.4164 82.7536C104.768 81.4809 110.61 78.3875 115.227 73.8522C118.27 70.7969 120.672 67.1666 122.292 63.1738C123.912 59.181 124.718 54.9058 124.662 50.5985C124.368 36.2278 114.988 22.8298 103.364 14.9379C85.8546 3.08163 64.9427 0.989352 45.024 7.59656C38.5867 9.79896 25.3444 18.3516 20.1394 24.7019L20.1578 24.7753ZM72.8513 61.482C73.3889 59.5632 73.734 57.5959 73.8813 55.6089C73.9548 54.509 73.9548 53.4053 73.8813 52.3053C73.4153 46.3598 71.2516 40.6721 67.6463 35.9158C65.5346 38.2591 63.887 40.9806 62.7908 43.9362C60.7314 49.5771 60.4998 55.721 62.1287 61.5004C65.6751 60.9459 69.2865 60.9459 72.8329 61.5004L72.8513 61.482ZM67.536 72.1453C69.1989 69.9704 70.5714 67.589 71.619 65.0609C68.9021 64.7122 66.1515 64.7122 63.4345 65.0609C64.4744 67.5984 65.8475 69.9869 67.5176 72.1637L67.536 72.1453ZM33.8416 42.8901C29.5598 44.2582 25.9285 47.1441 23.6339 51.0023C21.9171 53.8263 20.9383 57.0354 20.7873 60.335C20.6363 63.6347 21.3178 66.9193 22.7695 69.8879C25.1257 74.453 28.8215 78.1922 33.3634 80.6062C34.3612 81.1444 35.3933 81.6165 36.4533 82.0194C39.5155 74.4545 45.2011 68.2402 52.4728 64.5103C54.3884 63.5735 56.3901 62.8237 58.4503 62.2712C56.6671 55.8067 56.95 48.9479 59.2595 42.6515C60.6024 39.0738 62.6541 35.803 65.2921 33.0343C61.0395 28.1857 55.4682 24.6728 49.2542 22.9216C45.0797 21.8299 40.7291 21.5793 36.4565 22.1843C32.1839 22.7893 28.0749 24.2379 24.3696 26.4455C12.0469 33.8969 5.11302 48.7081 4.13823 62.6933C2.59329 83.7446 11.2376 102.869 26.9629 116.744C32.0759 121.259 46.2195 128.453 54.2385 129.738C53.4292 129.371 52.6383 128.986 51.8659 128.564C47.6613 126.224 43.9665 123.071 40.9979 119.29C38.0293 115.508 35.8465 111.173 34.5773 106.54C32.7641 99.6089 33.0069 92.3021 35.2762 85.5066C28.4459 82.9812 22.797 78.0177 19.4221 71.5764C17.6977 68.0446 16.8885 64.1377 17.0684 60.2131C17.2484 56.2886 18.4117 52.4717 20.4521 49.1119C23.1967 44.4641 27.5554 40.9832 32.7013 39.3295C34.799 38.6875 37.0111 38.506 39.1858 38.7975C41.3605 39.0889 43.4462 39.8464 45.2999 41.018C48.6064 43.1971 50.9803 46.5279 51.9578 50.3599C52.504 52.2074 52.5411 54.1676 52.0654 56.0344C51.5896 57.9011 50.6185 59.6055 49.2542 60.9681C48.0948 62.1455 46.6413 62.9925 45.044 63.4217C43.4467 63.8508 41.7635 63.8465 40.1685 63.4091C38.9224 62.9744 37.8102 62.2254 36.94 61.2348C36.0699 60.2443 35.4713 59.0459 35.2026 57.7563L34.7428 55.9209L38.4212 54.9849L38.8994 56.8203C39.0176 57.5002 39.3101 58.1381 39.7484 58.672C40.1867 59.2058 40.7559 59.6175 41.4007 59.8669C42.3506 60.0875 43.3417 60.0581 44.2767 59.7814C45.2117 59.5047 46.0587 58.9902 46.7345 58.2885C47.6345 57.3874 48.2712 56.2584 48.5758 55.0229C48.8805 53.7875 48.8416 52.4925 48.4633 51.2775C47.7306 48.3114 45.9051 45.7296 43.3503 44.0463C41.9447 43.1758 40.3659 42.6214 38.7237 42.4217C37.0816 42.222 35.4155 42.3818 33.8416 42.8901ZM65.0163 75.0268C62.7819 72.2558 60.9834 69.1614 59.6825 65.8501C57.7825 66.3524 55.9349 67.0346 54.1649 67.8873C53.1706 68.3739 52.2064 68.9194 51.2773 69.5208C46.3186 72.8745 42.4255 77.5745 40.0581 83.0656C43.1434 83.7324 46.329 83.7947 49.4381 83.2491C55.3707 82.2189 60.8241 79.3406 65.0163 75.0268ZM63.0483 108.815C66.3649 111.834 70.6802 113.526 75.1687 113.569C78.4781 113.645 81.7535 112.89 84.6941 111.373C87.6346 109.856 90.146 107.626 91.9976 104.888C94.7933 100.573 96.1929 95.505 96.007 90.3702C95.9714 89.2385 95.8608 88.1103 95.676 86.9932C87.5843 88.1311 79.3523 86.3266 72.4835 81.9093C70.6955 80.7069 69.032 79.3297 67.5176 77.7981C62.8127 82.6045 56.7137 85.8145 50.0818 86.9748C46.3093 87.6285 42.4435 87.5162 38.7155 86.6445C36.6593 92.7661 36.423 99.3508 38.035 105.603C39.1784 109.756 41.1381 113.641 43.7998 117.031C46.4616 120.422 49.7724 123.25 53.5396 125.352C66.1566 132.142 82.4888 130.803 95.2346 124.801C114.27 115.624 126.501 98.5742 130.731 78.0367C132.092 71.3561 131.265 55.5539 128.377 47.9739C128.377 48.8549 128.506 49.8093 128.524 50.6168C128.599 55.4155 127.713 60.1809 125.92 64.6339C124.126 69.0868 121.46 73.138 118.078 76.5501C112.959 81.5872 106.488 85.036 99.4464 86.4793C99.6688 87.7591 99.7978 89.0534 99.8326 90.3518C100.036 96.2552 98.4177 102.079 95.1978 107.035C92.9996 110.296 90.0149 112.954 86.5181 114.763C83.0213 116.571 79.1248 117.474 75.1871 117.386C69.7784 117.322 64.5816 115.278 60.5838 111.642C58.9771 110.152 57.714 108.332 56.882 106.307C56.0499 104.282 55.6688 102.1 55.765 99.9139C55.9936 95.9676 57.6928 92.2492 60.5286 89.4892C61.8655 88.0927 63.5557 87.0826 65.4204 86.5658C67.2852 86.0488 69.2553 86.0443 71.1225 86.5527C72.7274 86.9664 74.1925 87.8004 75.3662 88.9685C76.54 90.1365 77.3798 91.5962 77.7988 93.1966C78.0394 94.4889 77.9424 95.8213 77.5172 97.0653C77.092 98.3093 76.3529 99.4231 75.371 100.299L74.0468 101.602L71.3248 98.8311L72.6674 97.5097C73.195 97.0685 73.5993 96.4986 73.841 95.8554C74.0827 95.2122 74.1536 94.5176 74.0468 93.839C73.7694 92.9052 73.2487 92.0615 72.5378 91.3941C71.827 90.7267 70.9514 90.2594 70.0005 90.0398C68.7692 89.7065 67.4698 89.7167 66.2439 90.0695C65.018 90.4222 63.9127 91.1039 63.0483 92.0404C60.8796 94.1443 59.5691 96.9756 59.3699 99.9874C59.3045 101.637 59.5997 103.281 60.2349 104.806C60.8701 106.33 61.8301 107.698 63.0483 108.815ZM0 67.5937C0.0674709 81.5143 4.42061 95.078 12.4699 106.448C14.6821 109.629 17.1949 112.591 19.9739 115.294C20.8383 116.065 21.6476 117.129 23.1373 118.359C23.6155 118.763 23.7994 118.8 24.2776 119.203C32.7584 126.41 42.9241 131.366 53.8338 133.611C61.9448 135.446 66.7083 135.061 74.7641 134.694C81.6726 133.847 88.4201 131.998 94.7932 129.206C98.575 127.614 102.171 125.614 105.516 123.241L115.668 114.799L116.625 113.752L118.629 111.55L121.296 108.283C125.29 103.073 128.466 97.2869 130.713 91.1227C132.23 87.0208 133.363 82.7876 134.097 78.4772C134.942 73.5696 135.195 68.5787 134.851 63.611C134.256 53.4149 131.365 43.484 126.391 34.5576L123.191 29.3636C122.602 28.5377 122.069 27.7302 121.351 26.8676C120.634 26.005 120.248 25.436 119.512 24.6101L117.563 22.3343C114.254 18.732 110.594 15.4673 106.638 12.5887L104.155 10.9002C102.507 9.79219 100.801 8.77511 99.0417 7.85351C98.067 7.35797 97.3681 7.04596 96.3749 6.55042C91.6327 4.18362 86.5991 2.44964 81.4037 1.39313C67.088 -1.53326 52.21 0.177092 38.9362 6.27512C35.2905 7.99914 31.796 10.0251 28.4894 12.3317C27.5698 12.9557 26.9261 13.543 26.0801 14.1671C23.0111 16.4986 20.1831 19.1301 17.6381 22.0223C16.976 22.7564 16.3506 23.3621 15.7989 24.1146C10.799 30.1842 6.8628 37.0533 4.15663 44.4317C3.80718 45.4779 3.45773 46.3772 3.18185 47.3683C1.83813 51.6231 0.920167 56.0004 0.441411 60.4359L0.16553 65.9419C0.16553 66.2906 0.16553 66.4374 0.16553 66.6577C0.066408 66.9603 0.0106794 67.2755 0 67.5937Z" fill="#F78D1E" />
          </svg>
        </div>

        <div class="flex space-x-6 pl-24">
          <a href="<?php echo site_url(); ?>/gold" class="!bg-[#ffffff1a] !text-white px-4 py-2 rounded-full !text-lg">Gold</a>
          <a href="<?php echo site_url(); ?>/platinum" class="!bg-[#ffffff1a] !text-white px-4 py-2 rounded-full !text-lg">Diamond</a>
        </div>

      </div> -->

			<div class="text-center">
				<div class="text-2xl font-bold lg:text-4xl mb-4">
					Explore the Brilliance Today
				</div>
				<div class="!text-xl"><span class="text-[#F78D1E]">Gold, Silver, Platinum or Diamond</span> - The
					Perfect Piece Awaits</div>
			</div>
		</div>
	</section>

	<section class="!relative !z-100 lg:!hidden">
		<div class="text-center px-4 sm:px-8 md:px-12 lg:px-20 py-8 md:py-12 lg:py-16">
			<div class="text-2xl font-bold lg:text-4xl mb-3">
				Explore the Brilliance Today
			</div>
			<div class="!text-md text-[#F78D1E] mb-2">Gold, Silver, Platinum or Diamond</div>
			<div class="!text-md">- The Perfect Piece Awaits</div>
		</div>
	</section>


	<section class="pb-8 md:pb-12 lg:pb-16 lg:-mb-[100px] relative">
		<div
			class="bg-[linear-gradient(90deg,#F78D1E_0%,#FFAE59_100%)] max-md:!text-white md:!text-black py-8 px-10 md:rounded-2xl max-w-5xl mx-auto">
			<div class="flex flex-col md:flex-row md:justify-between gap-4 items-center">
				<div class="text-2xl md:text-3xl font-semibold">
					Connect With Us
				</div>
				<div class="text-xl md:text-2xl font-semibold">
					<a href="mailto:info@ejindia.com" class="flex gap-1 items-center max-md:!text-white md:!text-black">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
							stroke="currentColor" class="size-6">
							<path stroke-linecap="round" stroke-linejoin="round"
								d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
						</svg>

						info@ejindia.com
					</a>
				</div>
			</div>
		</div>
	</section>


	<section class="bg-[#131214]">
		<div class="px-4 sm:px-8 md:px-12 lg:px-20 py-10 md:py-12 lg:py-16">
			<div class="grid grid-cols-1 lg:grid-cols-4 gap-5">

				<!-- LEFT: Heading + Social (kept same for all viewports) -->
				<div class="flex flex-col gap-10 justify-between">
					<div class="text-2xl text-white font-semibold max-lg:text-center">Get The Latest News About Emerald.
					</div>

					<div class="flex gap-2 items-center max-lg:justify-center"> <a
							href="https://www.facebook.com/EmeraldJewelleryLTD" target="_blank"> <svg
								xmlns="http://www.w3.org/2000/svg" class="h-8" viewBox="0 0 41 41" fill="none">
								<path
									d="M20.0176 1.11816C30.6447 1.11816 39.2606 9.73893 39.2607 20.3623C39.2607 30.9895 30.64 39.6055 20.0176 39.6055C9.39421 39.6054 0.773438 30.9894 0.773438 20.3623C0.773537 9.73915 9.39442 1.11826 20.0176 1.11816Z"
									stroke="white" stroke-width="1.54766" />
								<path
									d="M17.1943 13.7227C17.1925 12.7063 17.5986 11.7292 18.3252 11.0068C19.052 10.2843 20.0402 9.87528 21.0732 9.87305H24.0186V12.0264H22C21.6549 12.0272 21.3131 12.095 20.9941 12.2266C20.675 12.3583 20.3843 12.5516 20.1396 12.7949C19.8949 13.0384 19.6998 13.3278 19.5674 13.6465C19.468 13.8856 19.4058 14.1378 19.3809 14.3945L19.3682 14.6504V18.6621H24.0156L23.7451 20.8125H19.3721V30.1299C19.2428 30.1339 19.1129 30.1387 18.9824 30.1387H18.9814C18.384 30.1393 17.7877 30.0958 17.1973 30.0098V20.8125H13.9385V18.6602H17.1943V13.7227Z"
									fill="white" stroke="white" stroke-width="1.54766" />
							</svg> </a> <a href="https://www.instagram.com/emeraldjewelleryin/" target="_blank"> <svg
								xmlns="http://www.w3.org/2000/svg" class="h-8" viewBox="0 0 42 41" fill="none">
								<path
									d="M21 1.11816C31.6271 1.11816 40.2431 9.73893 40.2432 20.3623C40.2432 30.9895 31.6224 39.6055 21 39.6055C10.3766 39.6054 1.75586 30.9894 1.75586 20.3623C1.75596 9.73915 10.3768 1.11826 21 1.11816Z"
									stroke="white" stroke-width="1.54766" />
								<path
									d="M28.2111 19.1051L15.7367 12.8678C14.9388 12.4689 14 13.0491 14 13.9412V26.0579C14 26.9499 14.9388 27.5301 15.7367 27.1312L28.2111 20.8939C28.9482 20.5254 28.9482 19.4736 28.2111 19.1051Z"
									stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</svg> </a> <a href="https://www.youtube.com/channel/UCMydLOMF5lfxBcwfK29gBIg"
							target="_blank"> <svg xmlns="http://www.w3.org/2000/svg" class="h-8" viewBox="0 0 41 41"
								fill="none">
								<path
									d="M20.9834 1.11816C31.6105 1.11816 40.2265 9.73893 40.2266 20.3623C40.2266 30.9895 31.6058 39.6055 20.9834 39.6055C10.36 39.6054 1.73926 30.9894 1.73926 20.3623C1.73936 9.73915 10.3602 1.11826 20.9834 1.11816Z"
									stroke="white" stroke-width="1.54766" />
								<path
									d="M26.1719 10.7729C27.247 10.7732 28.2789 11.2003 29.0391 11.9604C29.7518 12.6732 30.1709 13.6245 30.2207 14.6265L30.2266 14.8276V25.1724C30.2262 26.2473 29.7991 27.2785 29.0391 28.0386C28.2789 28.7988 27.247 29.2259 26.1719 29.2261H15.8281C14.753 29.2259 13.7211 28.7988 12.9609 28.0386C12.2007 27.2784 11.7737 26.2465 11.7734 25.1714V14.8276C11.7737 13.7526 12.2007 12.7206 12.9609 11.9604C13.6737 11.2477 14.625 10.8286 15.627 10.7788L15.8281 10.7729H26.1719ZM30.0498 15.1714C30.0479 14.0527 29.6024 12.9801 28.8115 12.189C28.0206 11.3978 26.9479 10.9519 25.8291 10.9497H16.1719C15.0529 10.9516 13.9797 11.3968 13.1885 12.188C12.3973 12.9792 11.9521 14.0524 11.9502 15.1714V24.8296C11.9524 25.9483 12.3983 27.021 13.1895 27.812C13.9806 28.6029 15.0532 29.0484 16.1719 29.0503H25.8291C26.9476 29.0481 28.0206 28.6029 28.8115 27.812C29.6025 27.0211 30.0476 25.9481 30.0498 24.8296V15.1714Z"
									fill="white" stroke="white" stroke-width="1.54766" />
								<path
									d="M21.001 15.7729C22.1215 15.7737 23.196 16.2198 23.9883 17.0122C24.7804 17.8046 25.2261 18.879 25.2266 19.9995L25.2148 20.312C25.161 21.0378 24.92 21.7391 24.5137 22.3472C24.0493 23.0421 23.3894 23.584 22.6172 23.9038C21.8449 24.2237 20.9946 24.3072 20.1748 24.144C19.3553 23.9809 18.6026 23.5786 18.0117 22.9878C17.4207 22.3967 17.0175 21.6435 16.8545 20.8237C16.6915 20.0039 16.7757 19.1536 17.0957 18.3813C17.4157 17.6093 17.9574 16.9491 18.6523 16.4849C19.3474 16.0206 20.1651 15.7728 21.001 15.7729ZM22.5723 16.2046C21.8218 15.8936 20.996 15.8118 20.1992 15.9702C19.4024 16.1287 18.6702 16.5198 18.0957 17.0942C17.5212 17.6687 17.1301 18.4009 16.9717 19.1978C16.8133 19.9945 16.8951 20.8203 17.2061 21.5708C17.517 22.3212 18.0433 22.9624 18.7188 23.4136C19.3943 23.8648 20.1886 24.1061 21.001 24.106H21.002C22.0899 24.1038 23.133 23.6702 23.9023 22.9009C24.6716 22.1317 25.1052 21.0893 25.1074 20.0015V19.9995C25.1076 19.1872 24.8662 18.3928 24.415 17.7173C23.9639 17.0419 23.3226 16.5155 22.5723 16.2046Z"
									fill="white" stroke="white" stroke-width="1.54766" />
								<path
									d="M26.5 14.7729C26.7828 14.7729 27.0041 14.8509 27.1318 14.936C27.1696 14.9612 27.1921 14.9837 27.207 14.9995C27.1921 15.0153 27.1696 15.0378 27.1318 15.063C27.0041 15.1481 26.7827 15.2261 26.5 15.2261C26.2173 15.2261 25.9959 15.1481 25.8682 15.063C25.83 15.0376 25.8069 15.0154 25.792 14.9995C25.8069 14.9837 25.83 14.9615 25.8682 14.936C25.9959 14.8509 26.2173 14.773 26.5 14.7729Z"
									fill="white" stroke="white" stroke-width="1.54766" />
							</svg> </a> </div>
				</div>

				<!-- RIGHT: Desktop grid (hidden on small screens) - keeps your original layout -->
				<div class="max-lg:hidden lg:block">
					<div class="text-lg text-semibold text-white mb-4">Company</div>
					<div class="space-y-3">
						<div><a href="<?php echo site_url('discover'); ?>" class="!text-[#C1C1C1]">About</a></div>
						<div><a href="<?php echo site_url('certifications'); ?>"
								class="!text-[#C1C1C1]">Certifications</a></div>
						<div><a href="<?php echo site_url('investors'); ?>" class="!text-[#C1C1C1]">Investors</a></div>
						<div><a href="<?php echo site_url('discover/journey'); ?>" class="!text-[#C1C1C1]">Our story</a>
						</div>
					</div>
				</div>

				<div class="max-lg:hidden lg:block">
					<div class="text-lg text-semibold text-white mb-4">Information</div>
					<div class="space-y-3">
						<!-- <div><a href="<?php echo site_url('contact'); ?>" class="!text-[#C1C1C1]">Collaborate With
								Us!</a></div> -->
						<div><a href="<?php echo site_url('careers'); ?>" class="!text-[#C1C1C1]">Careers</a></div>
						<div><a href="<?php echo site_url('corporate-gifting'); ?>" class="!text-[#C1C1C1]">Corporate
								Gifting</a></div>
						<div><a href="<?php echo site_url('contact'); ?>" class="!text-[#C1C1C1]">Contact us</a></div>

					</div>
				</div>

				<div class="max-lg:hidden lg:block">
					<div class="text-lg text-semibold text-white mb-4">Quick Links</div>
					<div class="space-y-3">
						<div><a href="<?php echo site_url('investors/investor-policy'); ?>"
								class="!text-[#C1C1C1]">Policies</a></div>
						<div><a href="<?php echo site_url('investors/annual-return'); ?>" class="!text-[#C1C1C1]">Annual
								Return</a></div>
						<div><a href="<?php echo site_url('investors/fixed-deposit-scheme'); ?>"
								class="!text-[#C1C1C1]">Fixed Deposit Scheme</a></div>
					</div>
				</div>

				<!-- MOBILE: Accordion version (visible on small, hidden on lg+) -->
				<div class="col-span-1 lg:hidden" x-data="footerAccordion()" x-init="">
					<!-- We keep the social block already above; now the accordion itself: -->
					<template x-for="(section, idx) in sections" :key="idx">
						<div>
							<button class="w-full flex items-center justify-between focus:outline-none"
								:aria-expanded="openIndex === idx" @click="toggle(idx)" :aria-controls="'sect-'+idx">
								<span class="text-white text-lg font-medium" x-text="section.title"></span>

								<!-- + / - icon -->
								<span class="ml-4 flex items-center">

									<svg x-cloak x-show="openIndex !== idx" xmlns="http://www.w3.org/2000/svg" fill="none"
										viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
										class="size-6 text-[#F78D1E]">
										<path stroke-linecap="round" stroke-linejoin="round"
											d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
									</svg>

									<svg x-cloak x-show="openIndex === idx" xmlns="http://www.w3.org/2000/svg" fill="none"
										viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
										class="size-6 text-[#F78D1E]">
										<path stroke-linecap="round" stroke-linejoin="round"
											d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
									</svg>


								</span>
							</button>

							<div x-cloak x-show="openIndex === idx" x-collapse :id="'sect-'+idx" class="pb-4">
								<div class="space-y-3 pl-5">
									<template x-for="(link, lidx) in section.links" :key="lidx">
										<div>
											<a :href="link.href" class="!text-[#C1C1C1] block" x-text="link.label"></a>
										</div>
									</template>
								</div>
							</div>
						</div>
					</template>
				</div>

			</div>























			<!-- Footer bottom row (unchanged) -->
			<div
				class="flex flex-col gap-4 items-center lg:flex-row lg:justify-between mt-5 border-t border-[#5A5A5A] pt-4">
				<div class="text-white">
					© <?php echo date('Y'); ?>, Emerald Pvt. Ltd. All rights reserved
				</div>

				<div x-data="{ open: false }">
					<!-- Trigger button -->
					<button
						@click="open = true"
						class="!text-[#89898A] !underline underline-offset-4 !text-xs md:!text-sm !capitalize">
						Privacy
						Policy</button>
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
								<h2 class="!text-[#F78D1E] !mb-0 !text-2xl  md:!text-3xl font-medium text-center">Privacy Policy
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
									<!-- <div class="text-center max-w-2xl mx-auto">
									<div class="text-[#F78D1E] !text-2xl  md:!text-3xl font-medium mb-4">Privacy Policy
									</div>
								</div> -->





									<div class="text-[#939393] max-w-5xl mx-auto">

										<p><span style="font-weight: 400;">An Emerald Jewellery  take your privacy very
												seriously. We ask that you read this Privacy Policy carefully as it
												contains important information about what to expect when we collect
												personal information about you, including how we will use your personal
												data and the steps that we take to ensure that it is kept safe.</span>
										</p>
										<p><span style="font-weight: 400;">Emerald Jewellery  shall process all personal
												information in accordance with data protection legislation and
												regulations relating to the processing of personal data and
												privacy.Emerald Jewellery is responsible as ‘controller’ of personal
												information for the purposes of those laws.</span></p>
										<p class="h-0.25 bg-[#5A5A5A]">

										</p>
										<!-- <p class="text-white"><b>What is personal information?</b></p> -->
										<p class="text-white"><b>What personal information do we collect about you?</b>
										</p>
										<p><span style="font-weight: 400;">In order to provide you with our services and
												products and the legitimate interests of Emerald  Jewellery, we may
												collect personal information about you from our websites, telephone
												conversations, emails, and written and oral communications. We may, for
												example, keep a record of your name, address, email address and/or
												telephone number.</span></p>
										<p><span style="font-weight: 400;">In addition to the information you knowingly
												provide, Emerald Jewellery collects the domain names and IP addresses of
												its visitors to the websites </span><a
												href="https://www.ejindia.com/"><span
													style="font-weight: 400;">https://www.ejindia.com</span></a><span
												style="font-weight: 400;"> along with usage statistics (for example,
												types of web browsers and operating systems used) and browsing history.
												This data is used to promote our services. Emerald  Jewellery may
												combine this information with the personally identifiable and other
												information it collects.</span></p>
										<p class="text-white"><b>How will we use your personal information?</b></p>
										<p><span style="font-weight: 400;">We will primarily use your personal
												information to provide our services and products to you.</span></p>
										<p><span style="font-weight: 400;">We may also use your personal information for
												one or more of the following purposes:</span></p>
										<ol class="!pl-4">
											<li><span style="font-weight: 400;">a) to process requests and purchases and
													manage your interactions with us;</span></li>
											<li><span style="font-weight: 400;">b) to communicate with you about
													services or products you have requested from us: for example, in the
													event that the service or product you have requested is unavailable;
													or if there is a query or problem with your requests; or when (in
													accordance with your preferences) we keep in touch with you about
													similar services or products;</span></li>
											<li><span style="font-weight: 400;">c) for record-keeping purposes;</span>
											</li>
											<li><span style="font-weight: 400;">d) to fulfil our legal obligations (for
													example, where we are required to keep records of transactions or
													share information with authorities);</span></li>
											<li><span style="font-weight: 400;">e) to improve the quality of our
													services;</span></li>
											<li><span style="font-weight: 400;">f) subject to the terms of this Privacy
													Policy and your preferences, for marketing purposes and so that we
													can improve and tailor the services and/or products we offer
													you;</span></li>
										</ol>
										<p><span style="font-weight: 400;">We may also use aggregate information and
												statistics for the purposes of monitoring website usage in order to help
												us to develop our website and our services. We may also provide such
												aggregate information to third parties, but these statistics will not
												include information that can be used to identify you.</span></p>
										<p class="text-white"><b>Disclosure of your personal information</b></p>
										<p><span style="font-weight: 400;">In order to provide our services and
												products, we may, occasionally, appoint other organisations to carry out
												some of the processing activities on our behalf. These may include, for
												example, technology hosts, printing companies and mailing houses. In
												these circumstances, we will ensure that personal information is
												properly protected and that it is only used in accordance with this
												Privacy Policy.</span></p>
										<p><span style="font-weight: 400;">In very limited circumstances, we may
												disclose your personal information to third parties if we are under a
												legal obligation to do so.</span></p>
										<p class="text-white"><b>What if you do not want to receive marketing
												information?</b></p>
										<p><span style="font-weight: 400;">We consider it is in Emerald Jewellery’s
												legitimate interest to keep you informed about what we offer. If you
												would rather not receive marketing information from us, please contact
												us (see the section “How to contact Emerald  Jewellery” below).</span>
										</p>
										<p><span style="font-weight: 400;">If you agree to us providing you with
												marketing information or Emerald  Jewellery news, you can always opt out
												at a later date or narrow your preferences. You are in control of what
												you receive. However, please note that where you withhold or withdraw
												your consent to be contacted in this way, we may be unable to keep you
												informed of new services, products, events and/or special offers that
												may interest you.</span></p>
										<p class="text-white"><b>Cookies and other information-gathering
												technologies</b></p>
										<p><span style="font-weight: 400;">Our website  </span><a
												href="https://www.ejindia.com/"><span
													style="font-weight: 400;">https://www.ejindia.com</span></a><span
												style="font-weight: 400;"> uses cookies.</span></p>
										<p><span style="font-weight: 400;">In common with many other website operators,
												we may use standard technology called ‘cookies’ on this site. Cookies
												are small pieces of information that are stored by your browser on your
												computer’s hard drive. Our cookies enable us to understand who has seen
												which pages and advertisements, to determine how frequently particular
												pages are visited and to determine the most popular areas of our
												website. Our cookies also enable us to enhance your visitor experience
												by storing information about the products and services that you select
												between visits so that we can provide you with focused information each
												time you visit our website.</span></p>
										<p><span style="font-weight: 400;">Most browsers automatically accept cookies,
												but you can usually change your browser to prevent cookies being stored,
												however if you turn cookies off this will limit the service that we are
												able to provide to you.</span></p>
										<p><span style="font-weight: 400;">Our cookies do not store sensitive
												information such as your name, address or payment details: they simply
												hold the ‘key’ that, once you are signed in, is associated with this
												information. However, if you would prefer to restrict, block or delete
												cookies from our websites, or any other website, you can use your
												browser to do this. Each browser is different, so check the ‘Help’ menu
												of your particular browser (or your mobile phone’s handset manual) to
												learn how to change your cookie preferences.</span></p>
										<p><b>How we protect and keep your personal information</b></p>
										<p><span style="font-weight: 400;">We keep your personal data for no longer than
												necessary for a lawful purpose, such as processing a purchase (or for a
												reasonable period after the purchase so that we can process any claim or
												query).</span></p>
										<p><span style="font-weight: 400;">We will also keep your contact details for as
												long as we believe you wish to hear from us using those contact
												details.</span></p>
										<p><span style="font-weight: 400;">Emerald  Jewellery takes the security of your
												personal information seriously. Emerald Jewellery will attempt to
												protect against the loss, misuse and alteration of your personal
												information. Emerald  Jewellery has implemented reasonable
												administrative, technical and physical measures to protect your personal
												information.</span></p>
										<p><span style="font-weight: 400;">However, you should be aware that the use of
												the Internet is not entirely secure and for this reason we cannot
												guarantee the security or integrity of any personal information which is
												transferred from you or to you via the Internet. We are not responsible
												for the contents or policies of external websites and recommend that you
												check the privacy and security policies and procedures of every website
												that you use and submit your personal details to.</span></p>
										<p><b>Access to your personal information and updating and correcting your
												personal information</b></p>
										<p><span style="font-weight: 400;">You have the right to request a copy of the
												information that we hold about you. If you would like a copy of some or
												all of your personal information, please send an email to</span><span
												style="font-weight: 400;"> info@ejindia.com</span></p>
										<p><span style="font-weight: 400;">We want to ensure that your personal
												information is accurate and up to date. If any of the information that
												you have provided to us changes, for example if you change your email
												address or name, please amend your details by contacting </span><span
												style="font-weight: 400;">info@ejindia.com</span></p>
										<p><span style="font-weight: 400;">You may ask us, or we may ask you, to correct
												information you or we think is inaccurate, and you may also ask us to
												remove information which is inaccurate or unnecessary. You have various
												other rights including the right to object to or restrict certain types
												of data processing, to withdraw consent where you have given it, to ask
												us to transfer your data to a third party, and to raise any concerns
												with the Information Commissioner.</span></p>
										<p class="text-[#F78D1E]"><b>Social media followers</b></p>
										<p class="text-white"><span style="font-weight: 400;">Interaction on social
												media</span></p>
										<p><span style="font-weight: 400;">If you follow one of our social media
												accounts, we receive basic personal data about you according to your
												profile: your account name, gender, general interests, location, age.
												You may also communicate with us directly and provide content in this
												way. Our legal basis for processing this data is our legitimate interest
												in providing social media and marketing content that is of interest to
												our followers on social media.</span></p>
										<p class="text-white"><span style="font-weight: 400;">Data Uses</span></p>
										<p><span style="font-weight: 400;">This personal data will be used within the
												terms and functionality of the social media sites.</span></p>
										<p class="text-white"><span style="font-weight: 400;">Data Sharing</span></p>
										<p><span style="font-weight: 400;">We are not responsible for the user terms or
												activities of third party sites. However, Emerald Jewellery will not
												sell your information nor permit others to do so. We will not share your
												information with any third party except as stated in this Privacy Policy
												or as required to operate our social media sites, provide our services
												and/or products to you and/or administer your account.</span></p>
										<p class="text-white"><b>Changes to Privacy Notice</b></p>
										<p><span style="font-weight: 400;">We keep our Privacy Policy under regular
												review. If we change our Privacy Policy we will post the changes on this
												page, where appropriate, place notices on other pages of our websites
												and advertise on our social media platforms. Any material changes that
												affect how your personal data is used will be provided to you, so that
												you may be aware of the information we collect and how we use it at all
												times. This Privacy Policy was last updated on 9/10/2019.</span></p>
										<p class="text-white"><b>How to contact Emerald Jewellery</b></p>
										<p><span style="font-weight: 400;">If you would like to contact Emerald
												Jewellery with any queries about our Privacy Policy, please send an
												email to </span><span style="font-weight: 400;">info@ejindia.com</span>
										</p>

									</div>

								</div>
							</section>
						</div>
					</div>
				</div>
			</div>





		</div>
	</section>

	<script>
		function footerAccordion() {
			return {
				openIndex: null,
				sections: [{
						title: 'Company',
						links: [{
								label: 'About',
								href: '<?php echo site_url('discover'); ?>'
							},
							{
								label: 'Certifications',
								href: '<?php echo site_url('certifications'); ?>'
							},
							{
								label: 'Investors',
								href: '<?php echo site_url('investors'); ?>'
							},
							{
								label: 'Our story',
								href: '<?php echo site_url('discover/journey'); ?>'
							}
						]
					},
					{
						title: 'Information',
						links: [{
								label: 'Collaborate With Us!',
								href: '<?php echo site_url('contact'); ?>'
							},
							{
								label: 'Careers',
								href: '<?php echo site_url('careers'); ?>'
							},
							{
								label: 'Corporate Gifting',
								href: '<?php echo site_url('corporate-gifting'); ?>'
							},
							{
								label: 'Contact us',
								href: '<?php echo site_url('contact'); ?>'
							}
						]
					},
					{
						title: 'Quick Links',
						links: [{
								label: 'Policies',
								href: '<?php echo site_url('discover/policies/'); ?>'
							},
							{
								label: 'Annual Return',
								href: '<?php echo site_url('investors/annual-return'); ?>'
							},
							{
								label: 'Fixed Deposit Scheme',
								href: '<?php echo site_url('investors/fixed-deposit-scheme'); ?>'
							}
						]
					}
				],
				toggle(idx) {
					this.openIndex = (this.openIndex === idx) ? null : idx;
				}
			}
		}
	</script>




</footer>

</div>

<?php wp_footer(); ?>
<!-- include Alpine.js in your layout if not already present -->
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>

</html>