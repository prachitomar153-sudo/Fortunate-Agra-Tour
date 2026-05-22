<!--Footer Section-->

<!-- WhatsApp Floating Button with Hover Text -->
<a href="https://wa.me/918077959277?text=Hello%20I%20am%20interested%20in%20your%20travel%20packages" 
   class="whatsapp-float" target="_blank">
   <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="WhatsApp" />
   <span class="whatsapp-text">Chat with us on WhatsApp</span>
</a>

		<section>
			<footer class="bg-dark-purple text-white">
				
         	<div class="footer-main border-bottom">
					<div class="container">
						<div class="row">
							
							<div class="col-xl-3 col-lg-6 col-md-12">
								<h6>Fortunate Agra Tours</h6>
								<a href="index.php">
							<img src="./assets//images/brand/logo.svg" alt="" class="img-color1">
						</a> <br><br>
								We invite you to explore India, embrace new cultures, and create memories. Let's embark on an extraordinary journey together!
							</div>
							
							<div class="col-xl-2 col-lg-6 col-md-12"> 
								<h6>Useful Links</h6>
								<ul class="list-unstyled mb-0"> 
									<li><a href="same-day-tours.php"><i class="fa fa-angle-double-right me-2 text-success"></i> Same Day Tours</a></li>
									<li><a href="golden-triangle-tours.php"><i class="fa fa-angle-double-right me-2 text-success"></i> Golden Triangle Tours</a></li>
									<li><a href="about.php"><i class="fa fa-angle-double-right me-2 text-success"></i> About</a></li>
									<li><a href="contact.php"><i class="fa fa-angle-double-right me-2 text-success"></i> Contact</a></li> 
									<li><a href="privacy-policy.php"><i class="fa fa-angle-double-right me-2 text-success"></i> Privacy Policy</a></li>
									<li><a href="blogs.php"><i class="fa fa-angle-double-right me-2 text-success"></i>Blogs</a></li>
								</ul>
							</div>
							
							<div class="col-xl-4 col-lg-6 col-md-12">
								<h6>Popular Tours</h6>
								<ul class="list-unstyled mb-0">
									<li><a href="classic-india-tour.php"><i class="fa fa-angle-double-right me-2 text-success"></i> Classic India Tour </a></li>
									<li><a href="royal-rajasthan-tour.php"><i class="fa fa-angle-double-right me-2 text-success"></i> Royal Rajasthan Tour</a></li>
									<li><a href="same-day-taj-mahal-tour-by-car.php"><i class="fa fa-angle-double-right me-2 text-success"></i> Same Day Taj Mahal Tour By Car</a></li>
									<li><a href="overnight-agra-tour-by-car-from-delhi.php"><i class="fa fa-angle-double-right me-2 text-success"></i> Agra Overnight Tour </a></li>
									<li><a href="taj-mahal-sunrise-tour.php"><i class="fa fa-angle-double-right me-2 text-success"></i> Taj Mahal Sunrise Tour</a></li>
								</ul>
							</div>
							
							<div class="col-xl-3 col-lg-6 col-md-12">
								<h6>Get In Touch</h6>
								<ul class="list-unstyled mb-0">
									<li>
										<a href="javascript:void(0)"><i class="fa fa-home me-3 text-success"></i> Fortunate Agra Tours, Fatehabad Rd, Tajganj, Agra, Uttar Pradesh - 282001</a>
									</li>
									<li>
										<a href="mailto:info@fortunateagratours.com"><i class="fa fa-envelope me-3 text-success fs-12"></i> info@fortunateagratours.com</a></li>
									<li>
										<a href="tel:918077959277"><i class="fa fa-phone me-3 text-success"></i> +91 8077959277</a>
									</li> 
								</ul>
							</div>
							
						</div>
					</div>
				</div>
				
				<div class="bg-dark-purple text-white-50 p-3">
					<div class="container">
						<div class="row d-flex">
							<div class="col-lg col-sm-12 mt-2 mb-2 text-start">
								Copyright © 2024-25 <a href="javascript:void(0)"  class="text-primary">Fortunate Agra Tours</a>. | <a href="javascript:void(0)" class="text-primary">  </a> All Rights Reserved
							</div>
							<div class="col-lg col-lg-auto col-sm-12 col">
								<div class="d-flex mb-0">
									<ul class="social-icons mb-0 mt-0">
									Payments: 	
									<li><i class="fa fa-cc-amex" aria-hidden="true"></i></li>
									<li><i class="fa fa-cc-visa" aria-hidden="true"></i></li>
									<li><i class="fa fa-credit-card-alt" aria-hidden="true"></i></li>
									<li><i class="fa fa-cc-mastercard" aria-hidden="true"></i></li>
									<li><i class="fa fa-cc-paypal" aria-hidden="true"></i></li>
									<li><i class="fa fa-cc-discover" aria-hidden="true"></i></li>
									<li><i class="fa fa-google-wallet" aria-hidden="true"></i></li>
									
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
				
			</footer>
		</section>
		<!--Footer Section-->
 
		<!-- Back to top -->
		<a href="#top" id="back-to-top" ><i class="fe fe-arrow-up"></i></a>

		<!-- JQuery js-->
		<script src="./assets/js/jquery.min.js"></script> 
		
		<script>
		    
		    $('#availabilityBtn').on('click', function(e) {
      e.preventDefault();
      var targetOffset = $('#priceTag').offset().top - 80;
      $('html, body').animate({ scrollTop: targetOffset }, 600);
    });
		    
		     $(function() {
      var $stickyBar = $('.sticky-bar'),
          $footer = $('footer');
      
      $(window).on('scroll', function() {
        // Top position of the footer
        var footerTop = $footer.offset().top;
        // Bottom position of the viewport
        var scrollBottom = $(window).scrollTop() + $(window).height();
        // Determine overlap if the viewport bottom is below the footer top
        var overlap = Math.max(0, scrollBottom - footerTop);
        // Immediately move the sticky bar upward by the overlap amount
        $stickyBar.css('transform', 'translateY(-' + overlap + 'px)');
      });
    });
		</script>
 
		<!-- Bootstrap js -->
		<script src="./assets/plugins/bootstrap/js/popper.min.js"></script>
		<script src="./assets/plugins/bootstrap/js/bootstrap.bundle.js"></script>

		<!-- Star Rating-2 Js-->
		<script src="./assets/plugins/ratings-2/jquery.star-rating.js"></script>
		<script src="./assets/plugins/ratings-2/star-rating.js"></script>


		<!--JQuery Sparkline Js-->
		<script src="./assets/js/jquery.sparkline.min.js"></script>

		<!-- Circle Progress Js-->
		<script src="./assets/js/circle-progress.min.js"></script>

		<!-- Selectize Js-->
		<script src="./assets/js/selectize.min.js"></script>

		<!--Internal :::  Counters -->
		<script src="./assets/plugins/counters/counterup.min.js"></script>
		<script src="./assets/plugins/counters/waypoints.min.js"></script>
		<script src="./assets/plugins/counters/numeric-counter.js"></script>

		<!--Owl Carousel js -->
		<script src="./assets/plugins/owl-carousel/owl.carousel.js"></script>
		<script src="./assets/js/owl-carousel.js"></script>

		<!--Horizontal Menu-->
		<script src="./assets/plugins/horizontal/horizontal-menu/horizontal.js"></script>

		<!--Internal :::   JQuery TouchSwipe js-->
		<script src="./assets/js/jquery.touchSwipe.min.js"></script>

		<!-- Perfect Scrollbar js -->
		<script src="./assets/plugins/perfect-scrollbar/perfect-scrollbar.js"></script>

		<!--Select2 js -->
		<script src="./assets/plugins/select2/select2.full.min.js"></script>
		<script src="./assets/js/select2.js"></script>

		<!-- Internal :::   Google Maps Plugin
		<script src="https://maps.google.com/maps/api/js?key=AIzaSyCW16SmpzDNLsrP-npQii6_8vBu_EJvEjA"></script>
		<script src="./assets/plugins/jQuery-Google-Map/jquery.googlemap.js"></script>
		<script src="./assets/plugins/jQuery-Google-Map/map.js"></script>-->

		<!-- Cookie js 
		<script src="./assets/plugins/cookie/jquery.ihavecookies.js"></script>
		<script src="./assets/plugins/cookie/cookie.js"></script>-->

		<!--Auto Complete js -->
		<script src="./assets/plugins/autocomplete/jquery.autocomplete.js"></script>
		<script src="./assets/plugins/autocomplete/autocomplete.js"></script>

		<!-- Internal :::   wickedpicker js -->
		<script src="./assets/plugins/wildtime/wickedpicker.min.js"></script>

		<!-- Internal :::   Timepicker js -->
		<script src="./assets/plugins/jquery-timepicker/jquery.timepicker.js"></script>
		<script src="./assets/js/timepicker.js"></script>

		<!-- Internal :::   Jquery flexdatalist js -->
		<script src="./assets/plugins/jquery.flexdatalist/jquery.flexdatalist.js"></script>
		<script src="./assets/plugins/jquery.flexdatalist/data-list.js"></script> 
        
        <!-- Internal :::   Jquery Cloudflare js -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>

		<!-- Internal :::   Datepicker js -->
		<script src="./assets/plugins/date-picker/jquery-ui.js"></script>

		<!-- primo js-->
		<script src="./assets/plugins/primo-slider/primo-slider.min.js"></script>

		<!-- Internal :::   Datepicker Custom js -->
		<script src="./assets/js/date-picker.js"></script>

		<!-- Sticky Js-->
		<script src="./assets/js/sticky.js"></script>

		<!-- Internal :  Swipe Js-->
		<script src="./assets/js/swipe.js"></script>

		<!-- Scripts Js-->
		<script src="./assets/js/scripts.js"></script>

		<!-- Theme color Js-->
		<script src="./assets/js/themeColors.js"></script>

		<!-- Switcher Styles Js-->
		<script src="./assets/js/switcher-styles.js"></script>

		<!-- Custom Js-->
		<script src="./assets/js/custom.js"></script>


<script>
        const lightbox = document.getElementById('lightbox-overlay');
        const lightboxImg = document.getElementById('lightbox-img');
        const images = document.querySelectorAll('.lightbox-trigger');

        let currentIndex = 0;
        let imageSources = [];

        // Store all image sources
        images.forEach((img, index) => {
            imageSources.push(img.src);
            img.addEventListener('click', () => {
                currentIndex = index;
                openLightbox(imageSources[currentIndex]);
            });
        });

        function openLightbox(src) {
            lightbox.classList.add('active');
            lightboxImg.src = src;
        }

        function closeLightbox() {
            lightbox.classList.remove('active');
        }

        function prevImage() {
            currentIndex = (currentIndex - 1 + imageSources.length) % imageSources.length;
            lightboxImg.src = imageSources[currentIndex];
        }

        function nextImage() {
            currentIndex = (currentIndex + 1) % imageSources.length;
            lightboxImg.src = imageSources[currentIndex];
        }

        // Close Lightbox on Click Outside
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) {
                closeLightbox();
            }
        });
    </script>


    <script>
        $(document).ready(function() {
            $("#arrival").datepicker({
                dateFormat: "DD, d MM yy",
                minDate: 0,
                showAnim: "slideDown"
            });
            
            const phoneInput = document.querySelector("#phone");
            window.intlTelInput(phoneInput, { separateDialCode: true });

            $.getJSON("https://restcountries.com/v3.1/all", function(countries) {
                countries.sort((a, b) => a.name.common.localeCompare(b.name.common));
                $("#country").append('<option value="">Select Country</option>');
                countries.forEach(country => {
                    $("#country").append(`<option value="${country.name.common}">${country.name.common}</option>`);
                });
            });
        });
    </script> 
     
	</body>
</html>