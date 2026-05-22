<?php

$categorylink = 'contact';
$category = 'Conact Us';

include('./header.php');

include('./category-banner-2.php');

?> 

 <div class="sptb">
			<div class="container">
				<div class="">
					<div class="row">
						<div class="col-lg-8 col-xl-8 col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Get In Touch With Me</div>
								</div>
								<div class="card-body">
									<label class="font-weight-semibold">Fill to Contact <sup class="text-danger">*</sup></label>
									<form action="contact-mailer.php" method="post" enctype="multipart/form-data">
										<div class="form-group">
											<input type="text" class="form-control" name="fname" placeholder="First Name" required>
										</div>
										<div class="form-group">
											<input type="text" class="form-control" name="lname" placeholder="Last Name" required>
										</div>
										<div class="form-group">
											<input type="email" class="form-control" name="email" placeholder="Email Address" required>
										</div>
										<div class="form-group">
											<input type="number" class="form-control" name="phone" placeholder="Phone Number" required>
										</div>
										<div class="form-group">
											<textarea class="form-control" name="message" rows="6" placeholder="Message" required></textarea>
										</div>
										<button type="submit" class="btn btn-primary btn-block">Send Message</button>
									</form>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-xl-4 col-md-12">
							<div class="">
								<div class="px-4">
									<div class="h-300 br-5 overflow-hidden">
										<div class="map-header-layer" id="map2">  
											
											<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3550.8640727250827!2d78.03409767544697!3d27.129090976518814!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6bf5d743780d79df%3A0x7f94559ba9dda030!2sFortunate%20Agra%20Tours!5e0!3m2!1sen!2sin!4v1749290418605!5m2!1sen!2sin" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
										
										</div>
									</div>
									<div class="item-user mt-5">
										<div class="d-flex">
											<span><i class="fa fa-map me-3 mb-0 bg-primary text-white"></i></span>
											<h6 class="leading-normal"><span class="font-weight-semibold"></span><a href="javascript:void(0)" class="text-body">Fortunate Agra Tours, Fatehabad Rd, Tajganj, Agra, Uttar Pradesh - 282001</a></h6>
										</div>
									</div>
									<div class="item-user mt-4">
										<div class="d-flex">
											<span><i class="fa fa-envelope me-3 mb-0 bg-secondary text-white"></i></span>
											<h6 class="leading-normal mt-1"><span class="font-weight-semibold"></span><a href="mailto:info@fortunateagratours.com" class="text-body">info@fortunateagratours.com</a></h6>
										</div>
									</div>
									<div class="item-user mt-4">
										<div class="d-flex">
											<span><i class="fa fa-phone me-3 mb-0 bg-success text-white"></i></span>
											<h6 class="leading-normal mt-1"><span class="font-weight-semibold"></span>
											<a href="tel:+918077959277" class="text-body">+91 8077959277</a>
											<a href="tel:+919870976093" class="text-body">+91 9870976093</a> 
											</h6>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>



<?php

//include('./assistance.php');
 
include('./footer.php');

?>