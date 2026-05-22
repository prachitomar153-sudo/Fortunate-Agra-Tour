<?php

include('./header.php');

include('./banner-slider.php');

?> 

<section class="sptb bg-white">

    <div class="container">
				
	<div class="section-title center-block text-center">

	<div class="item-card2-desc d-inline-flex mt-3 mb-2">

	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 border-end text-dark">
		<i class="fe fe-users me-1 d-inline-block"></i> Skip the Line</a>
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 border-end text-dark">
		<i class="fa fa-usd me-1 d-inline-block"></i> Free Cancellation</a>
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 text-dark">
		<i class="fe fe-clock me-1 d-inline-block"></i> 24X7 Support</a> 

    </div>
		
	<h2>Delhi Agra Trip | Same Day Tours</h2>
	
	<p>Experience Delhi Agra day trip, a journey through history and marvel at the breathtaking beauty of the Taj Mahal and Delhi monuments , all in just one day.</p>
		
	</div>
 
	<div class="row">
		
		<?php
		
		 $tours = array ( 
	
                           array('same-day-taj-mahal-tour-by-car-from-delhi.jpg',
                                 'Same Day Taj Mahal Tour by Car',
                                 'Delhi - Agra - Taj Mahal - Agra Fort - Lunch - Itimad-Ud-Daula - Delhi',
                                 './same-day-taj-mahal-tour-by-car.php'),
	
                          array('taj-mahal-sunrise-tour.jpg',
								'Taj Mahal Sunrise Tour',
								'Delhi - Agra - Taj Mahal at Sunrise - Breakfast - Agra Fort - Itimad-Ud-Daula - Delhi',
								'./taj-mahal-sunrise-tour.php'),
			 
			              array('same-day-delhi-tour.jpg',
								'Same Day Delhi Tour',
								'Qutub Minar - India Gate - Lotus Temple - Lunch - Red Fort - Jama Masjid - Chandni Chowk ',
								'./same-day-delhi-tour.php')
 
                             ); 

        for ($i = 0; $i <= ROUND(count($tours)-1); $i++) {
		
		?>
		
        <div class="col-lg-4 col-md-6">
	    <div class="card overflow-hidden">
        <div class="ieh-100">
			
        <div class="item-card9-img w-100">
			
        <div class="item-card9-imgs">
            <img src="./assets/images/same-day-tours/<?=$tours[$i][0]?>" alt="img" class="cover-image"> 
        </div>
        <div class="item-card9-icons">
            <a href="javascript:void(0)" class="item-card9-icons1 wishlist"> <i class="fa fa fa-share"></i></a>
        </div>
        <div class="item-cardreview-absolute bg-warning">
			<i class="fe fe-clock me-1"></i> Same Day Tours
		</div>
			
        </div>
			
		<div class="card border-0 mb-0 br-0">
        <div class="card-body h-100"> <div class="item-card9">
        
		<div class> Rating: 
            <span class="custom-control-label">
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow me-2"><i class="fa fa-star"></i></span>
			</span>
		</div>
																	
		<a href="<?=$tours[$i][3]?>" class="text-dark">
			<h4 class="font-weight-semibold2 mt-0 mb-1 leading-normal">
				<?=$tours[$i][1]?>
			</h4>
		</a>
		
		<div class=""> <p class="mt-1 mb-3"></p> </div>
		
		<a href="javascript:void(0)" class="mt-1 mb-0 me-3 text-dark">
			<b><i class="fe fe-map-pin me-1"></i>Itinerary: </b>
			<?=$tours[$i][2]?>
		</a>
			
		</div> </div>
		
		<div class="card-body d-flex">															
		<a class="btn btn-primary" href="<?=$tours[$i][3]?>">Read More</a>
																	
			<div class="ms-auto">
			<span class="text-yellow"></span> Assist me to Book
				<a href="https://wa.me/918077959277?text=Hi, I need help regarding booking of - *<?=$tours[$i][1]?>*" target="_blank" class="text-dark">
				<span class="badge bg-success text-white ms-2">
					<font size="+2"><i class="fa fa-whatsapp"></i></font>
				</span>
				</a>
		    </div>
		</div>
		
		</div>
		</div>
	 </div>
  </div>
		
		<?php
			
		}
		
		?>
		
		<div class="showmore-button">
			<a href="same-day-tours.php"><div class="showmore-button-inner more">Show More</div></a>
		</div>
		
	</div>
				
   </div>
	
</section>

<section class="sptb">
	
    <div class="container">
				
	<div class="section-title center-block text-center">
	 
	<div class="item-card2-desc d-inline-flex mt-3 mb-2">
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 border-end text-dark">
		<i class="fe fe-users me-1 d-inline-block"></i> Skip the Line</a>
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 border-end text-dark">
		<i class="fa fa-usd me-1 d-inline-block"></i> Free Cancellation</a> 
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 text-dark">
		<i class="fe fe-clock me-1 d-inline-block"></i> 24X7 Support</a> 
    </div>
		
	<h2>Golden Triangle Tours</h2>
	
	<p>Discover Our Golden Triangle Tours, where every moment echoes with history and grandeur.</p>
		
	</div>
 
	<div class="row">
		
		<?php
		
		 $tours = array ( 
	 
                           array('golden-triangle-tour-3-days.jpg',
								 'Golden Triangle Tour 3 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-3-days.php'),
			 
                           array('golden-triangle-tour-5-days.jpg',
								 'Golden Triangle Tour 5 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-5-days.php'),
	
                            array('golden-triangle-tour-with-tiger-safari.jpg',
								 'Golden Triangle Tour with Tiger Safari',
								 'Delhi - Agra - Jaipur - Ranthambhore',
								 './golden-triangle-tour-with-tiger-safari.php')
 
                             ); 

        for ($i = 0; $i <= ROUND(count($tours)-1); $i++) { 
		
		?>
		
        <div class="col-lg-4 col-md-6">
	 <div class="card overflow-hidden">
        <div class="ieh-100">
			
        <div class="item-card9-img w-100">
			
        <div class="item-card9-imgs">
            <img src="./assets/images/golden-triangle-tours/<?=$tours[$i][0]?>" alt="img" class="cover-image"> 
        </div>
        <div class="item-card9-icons">
            <a href="javascript:void(0)" class="item-card9-icons1 wishlist"> <i class="fa fa fa-share"></i></a>
        </div>
        <div class="item-cardreview-absolute bg-warning">
			<i class="fe fe-clock me-1"></i> Golden Triangle Tours
		</div>
			
        </div>
			
		<div class="card border-0 mb-0 br-0">
        <div class="card-body h-190"> <div class="item-card9">
        
		<div class> Rating: 
            <span class="custom-control-label">
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow me-2"><i class="fa fa-star"></i></span>
			</span>
		</div>
																	
		<a href="<?=$tours[$i][3]?>" class="text-dark">
			<h4 class="font-weight-semibold2 mt-0 mb-1 leading-normal">
				<?=$tours[$i][1]?>
			</h4>
		</a>
		
		<div class=""> <p class="mt-1 mb-3"></p> </div>
		
		<a href="javascript:void(0)" class="mt-1 mb-0 me-3 text-dark">
			<b><i class="fe fe-map-pin me-1"></i>Itinerary: </b>
			<?=$tours[$i][2]?>
		</a>
			
		</div> </div>
		
		<div class="card-body d-flex">															
		<a class="btn btn-primary" href="<?=$tours[$i][3]?>">Read More</a>
																	
			<div class="ms-auto">
			<span class="text-yellow"></span> Assist me to Book
				<a href="https://wa.me/918077959277?text=Hi, I need help regarding booking of - *<?=$tours[$i][1]?>*" target="_blank" class="text-dark">
				<span class="badge bg-success text-white ms-2">
					<font size="+2"><i class="fa fa-whatsapp"></i></font>
				</span>
				</a>
		    </div>
		</div>
		
		</div>
		</div>
	 </div>
  </div>
		
		<?php
			
		}
		
		?>
		
		<div class="showmore-button">
			<a href="golden-triangle-tours.php"><div class="showmore-button-inner more">Show More</div></a>
		</div>
		
	</div>
				
   </div>
	
</section>

<section class="sptb bg-white">

    <div class="container">
				
	<div class="section-title center-block text-center">

	<div class="item-card2-desc d-inline-flex mt-3 mb-2">

	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 border-end text-dark">
		<i class="fe fe-users me-1 d-inline-block"></i> Skip the Line</a>
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 border-end text-dark">
		<i class="fa fa-usd me-1 d-inline-block"></i> Free Cancellation</a>
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 text-dark">
		<i class="fe fe-clock me-1 d-inline-block"></i> 24X7 Support</a> 

    </div>
		
	<h2>Over Night Tours</h2>
	
	<p>Experience OverNight tour, a journey through history and marvel at the breathtaking beauty of the Overnight Tour, all in just one day.</p>
		
	</div>
 
	<div class="row">
		
		<?php
		
		 $tours = array ( 
	
      	 
  array('delhi-and-agra-private-trip-from-delhi-by-car.jpg',
  'From Delhi 2 Days Taj Mahal and Agra Overnight Tour',
  'Delhi - Agra - Delhi',
  './from-delhi-2-days-taj-mahal-and-agra- overnigh-tour.php'),
  
  array('2-days-delhi-city-tour-explore-all-in-delhi.jpg',
  '2 Days Delhi City Tour – Explore All in Delhi',
  'Delhi – Old Delhi – New Delhi',
  './2-days-delhi-city-tour-explore-all-in-delhi.php'),
			 
			 
  array('overnight-agra-tour-by-car-from-delhi.jpg',
  'Overnight Agra Tour by Car from Delhi',
  'Delhi - Agra - Delhi',
  './overnight-agra-tour-by-car-from-delhi.php')
 
                             ); 

        for ($i = 0; $i <= ROUND(count($tours)-1); $i++) {
		
		?>
		
        <div class="col-lg-4 col-md-6">
	    <div class="card overflow-hidden">
        <div class="ieh-100">
			
        <div class="item-card9-img w-100">
			
        <div class="item-card9-imgs">
            <img src="./assets/images/overnight-tours/<?=$tours[$i][0]?>" alt="img" class="cover-image"> 
        </div>
        <div class="item-card9-icons">
            <a href="javascript:void(0)" class="item-card9-icons1 wishlist"> <i class="fa fa fa-share"></i></a>
        </div>
        <div class="item-cardreview-absolute bg-warning">
			<i class="fe fe-clock me-1"></i> Same Day Tours
		</div>
			
        </div>
			
		<div class="card border-0 mb-0 br-0">
        <div class="card-body h-100"> <div class="item-card9">
        
		<div class> Rating: 
            <span class="custom-control-label">
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow me-2"><i class="fa fa-star"></i></span>
			</span>
		</div>
																	
		<a href="<?=$tours[$i][3]?>" class="text-dark">
			<h4 class="font-weight-semibold2 mt-0 mb-1 leading-normal">
				<?=$tours[$i][1]?>
			</h4>
		</a>
		
		<div class=""> <p class="mt-1 mb-3"></p> </div>
		
		<a href="javascript:void(0)" class="mt-1 mb-0 me-3 text-dark">
			<b><i class="fe fe-map-pin me-1"></i>Itinerary: </b>
			<?=$tours[$i][2]?>
		</a>
			
		</div> </div>
		
		<div class="card-body d-flex">															
		<a class="btn btn-primary" href="<?=$tours[$i][3]?>">Read More</a>
																	
			<div class="ms-auto">
			<span class="text-yellow"></span> Assist me to Book
				<a href="https://wa.me/918077959277?text=Hi, I need help regarding booking of - *<?=$tours[$i][1]?>*" target="_blank" class="text-dark">
				<span class="badge bg-success text-white ms-2">
					<font size="+2"><i class="fa fa-whatsapp"></i></font>
				</span>
				</a>
		    </div>
		</div>
		
		</div>
		</div>
	 </div>
  </div>
		
		<?php
			
		}
		
		?>
		
		<div class="showmore-button">
			<a href="overnight-tours.php"><div class="showmore-button-inner more">Show More</div></a>
		</div>
		
	</div>
				
   </div>
	
</section>

<section class="sptb">
	
    <div class="container">
				
	<div class="section-title center-block text-center">
	 
	<div class="item-card2-desc d-inline-flex mt-3 mb-2">
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 border-end text-dark">
		<i class="fe fe-users me-1 d-inline-block"></i> Skip the Line</a>
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 border-end text-dark">
		<i class="fa fa-usd me-1 d-inline-block"></i> Free Cancellation</a> 
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 text-dark">
		<i class="fe fe-clock me-1 d-inline-block"></i> 24X7 Support</a> 
    </div>
		
	<h2>Golden Triangle Tours With Extension</h2>
	
	<p>Discover Our Golden Triangle Tours With Extension, where every moment echoes with history and grandeur.</p>
		
	</div>
 
	<div class="row">
		
		<?php
		
		 $tours = array ( 
	 
                           array('golden-triangle-tour-3-days.jpg',
								 'Golden Triangle Tour 3 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-3-days.php'),
			 
                           array('golden-triangle-tour-5-days.jpg',
								 'Golden Triangle Tour 5 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-5-days.php'),
	
                            array('golden-triangle-tour-with-tiger-safari.jpg',
								 'Golden Triangle Tour with Tiger Safari',
								 'Delhi - Agra - Jaipur - Ranthambhore',
								 './golden-triangle-tour-with-tiger-safari.php')
 
                             ); 

        for ($i = 0; $i <= ROUND(count($tours)-1); $i++) { 
		
		?>
		
        <div class="col-lg-4 col-md-6">
	 <div class="card overflow-hidden">
        <div class="ieh-100">
			
        <div class="item-card9-img w-100">
			
        <div class="item-card9-imgs">
            <img src="./assets/images/golden-triangle-tours/<?=$tours[$i][0]?>" alt="img" class="cover-image"> 
        </div>
        <div class="item-card9-icons">
            <a href="javascript:void(0)" class="item-card9-icons1 wishlist"> <i class="fa fa fa-share"></i></a>
        </div>
        <div class="item-cardreview-absolute bg-warning">
			<i class="fe fe-clock me-1"></i> Golden Triangle Tours
		</div>
			
        </div>
			
		<div class="card border-0 mb-0 br-0">
        <div class="card-body h-190"> <div class="item-card9">
        
		<div class> Rating: 
            <span class="custom-control-label">
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow me-2"><i class="fa fa-star"></i></span>
			</span>
		</div>
																	
		<a href="<?=$tours[$i][3]?>" class="text-dark">
			<h4 class="font-weight-semibold2 mt-0 mb-1 leading-normal">
				<?=$tours[$i][1]?>
			</h4>
		</a>
		
		<div class=""> <p class="mt-1 mb-3"></p> </div>
		
		<a href="javascript:void(0)" class="mt-1 mb-0 me-3 text-dark">
			<b><i class="fe fe-map-pin me-1"></i>Itinerary: </b>
			<?=$tours[$i][2]?>
		</a>
			
		</div> </div>
		
		<div class="card-body d-flex">															
		<a class="btn btn-primary" href="<?=$tours[$i][3]?>">Read More</a>
																	
			<div class="ms-auto">
			<span class="text-yellow"></span> Assist me to Book
				<a href="https://wa.me/918077959277?text=Hi, I need help regarding booking of - *<?=$tours[$i][1]?>*" target="_blank" class="text-dark">
				<span class="badge bg-success text-white ms-2">
					<font size="+2"><i class="fa fa-whatsapp"></i></font>
				</span>
				</a>
		    </div>
		</div>
		
		</div>
		</div>
	 </div>
  </div>
		
		<?php
			
		}
		
		?>
		
		<div class="showmore-button">
			<a href="golden-triangle-tours.php"><div class="showmore-button-inner more">Show More</div></a>
		</div>
		
	</div>
				
   </div>
	
</section>

<section class="sptb bg-white">
	
    <div class="container">
				
	<div class="section-title center-block text-center">
	 
	<div class="item-card2-desc d-inline-flex mt-3 mb-2">
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 border-end text-dark">
		<i class="fe fe-users me-1 d-inline-block"></i> Skip the Line</a>
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 border-end text-dark">
		<i class="fa fa-usd me-1 d-inline-block"></i> Free Cancellation</a> 
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 text-dark">
		<i class="fe fe-clock me-1 d-inline-block"></i> 24X7 Support</a> 
    </div>
		
	<h2>More Popular Tours</h2>
	
	<p>Unforgettable journeys with Fortunate Agra Tours, where ancient traditions, majestic architecture, and timeless tales come to life.</p>
		
	</div>
 
	<div class="row">
		
		<?php
		
		 $tours = array ( 
	
                           array('royal-rajasthan-tours.jpg',
								 'Royal Rajasthan Tour',
								 'Delhi - Mandawa - Bikaner - Jaisalmer - Jodhpur - Udaipur - Pushkar - Jaipur - Agra',
								 './royal-rajasthan-tour.php'),
	
                           array('classic-india-tour-varanasi.jpg',
								 'Classic India Tour',
								 'Delhi - Jaipur- Agra - Jhansi - Orcha - Khajuraho - Varanasi',
								 './classic-india-tour.php'),
	
                           array('golden-triangle-with-khajuraho.jpg',
								 'Golden triangle with Orcha and Khajuraho',
								 'Delhi - Jaipur- Agra - Jhansi - Orcha - Khajuraho',
								 './golden-triangle-tour-with-orcha-khajuraho.php')
 
                             ); 

        for ($i = 0; $i <= ROUND(count($tours)-1); $i++) { 
		
		?>
		
        <div class="col-lg-4 col-md-6">
	 <div class="card overflow-hidden">
        <div class="ieh-100">
			
        <div class="item-card9-img w-100">
			
        <div class="item-card9-imgs">
            <img src="./assets/images/popular-tours/<?=$tours[$i][0]?>" alt="img" class="cover-image"> 
        </div>
        <div class="item-card9-icons">
            <a href="javascript:void(0)" class="item-card9-icons1 wishlist"> <i class="fa fa fa-share"></i></a>
        </div>
        <div class="item-cardreview-absolute bg-warning">
			<i class="fe fe-clock me-1"></i> Popular Tours
		</div>
			
        </div>
			
		<div class="card border-0 mb-0 br-0">
        <div class="card-body h-190"> <div class="item-card9">
        
		<div class> Rating: 
            <span class="custom-control-label">
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow me-2"><i class="fa fa-star"></i></span>
			</span>
		</div>
																	
		<a href="<?=$tours[$i][3]?>" class="text-dark">
			<h4 class="font-weight-semibold2 mt-0 mb-1 leading-normal">
				<?=$tours[$i][1]?>
			</h4>
		</a>
		
		<div class=""> <p class="mt-1 mb-3"></p> </div>
		
		<a href="javascript:void(0)" class="mt-1 mb-0 me-3 text-dark">
			<b><i class="fe fe-map-pin me-1"></i>Itinerary: </b>
			<?=$tours[$i][2]?>
		</a>
			
		</div> </div>
		
		<div class="card-body d-flex">															
		<a class="btn btn-primary" href="<?=$tours[$i][3]?>">Read More</a>
																	
			<div class="ms-auto">
			<span class="text-yellow"></span> Assist me to Book
				<a href="https://wa.me/918077959277?text=Hi, I need help regarding booking of - *<?=$tours[$i][1]?>*" target="_blank" class="text-dark">
				<span class="badge bg-success text-white ms-2">
					<font size="+2"><i class="fa fa-whatsapp"></i></font>
				</span>
				</a>
		    </div>
		</div>
		
		</div>
		</div>
	 </div>
  </div>
		
		<?php
			
		}
		
		?>
		
		<div class="showmore-button">
			<a href="popular-tours.php"><div class="showmore-button-inner more">Show More</div></a>
		</div>
		
	</div>
				
   </div>
	
</section>

<section class="sptb">
	
    <div class="container">
				<div class="section-title center-block text-center">
					<span class="heading-style text-secondary">Destinations</span>
					<h2>Top Destinatins In India</h2>
					<p>India offers a plethora of top tourist destinations, including the majestic Taj Mahal in Agra, the vibrant city of Jaipur and the spiritual ghats of Varanasi.</p>
				</div>
                <div class="owl-carousel owl-carousel-icons2">
					
					
					<div class="item">
						<div class="item-card overflow-hidden mb-0">
							<div class="item-card-desc">
								<a href="agra.php"></a>
								<div class="card text-center overflow-hidden mb-0">
									<div class="card-img">
										<img loading="lazy" src="./assets/images/destinations/agra.jpg" alt="agra" class="cover-image">
									</div>
									<div class="item-card-text text-start">
								       <div class=" d-inline-flex ms-auto">
											<div class="rating-star sm block my-rating-5" data-stars="5s">
											</div> 
										</div>
										<h4 class="mb-2">Agra</h4>
										<small class="text-white"> <i class="me-3 fe fe-eye"></i> Iconic Taj Mahal, Mughal Architecture, Timeless Love Symbol </small>
									</div>
								</div>
							</div>
						</div>
				   </div>
					
				 
			    	<div class="item">
						<div class="item-card overflow-hidden mb-0">
							<div class="item-card-desc">
								<a href="delhi.php"></a>
								<div class="card text-center overflow-hidden mb-0">
									<div class="card-img">
										<img loading="lazy" src="./assets/images/destinations/delhi.jpg" alt="delhi" class="cover-image">
									</div>
									<div class="item-card-text text-start">
								       <div class=" d-inline-flex ms-auto">
											<div class="rating-star sm block my-rating-5" data-stars="5s">
											</div> 
										</div>
										<h4 class="mb-2">Delhi</h4>
										<small class="text-white"> <i class="me-3 fe fe-eye"></i> The Capital City of India is Popular for its Rich Cultures and Traditions. </small>
									</div>
								</div>
							</div>
						</div>
				   </div>		
					
					
				 
				<div class="item">
						<div class="item-card overflow-hidden mb-0">
							<div class="item-card-desc">
								<a href="jaipur.php"></a>
								<div class="card text-center overflow-hidden mb-0">
									<div class="card-img">
										<img loading="lazy" src="./assets/images/destinations/jaipur.jpg" alt="jaipur" class="cover-image">
									</div>
									<div class="item-card-text text-start">
								       <div class=" d-inline-flex ms-auto">
											<div class="rating-star sm block my-rating-5" data-stars="5s">
											</div> 
										</div>
										<h4 class="mb-2">Jaipur</h4>
										<small class="text-white"> <i class="me-3 fe fe-eye"></i> Pink City, majestic forts, vibrant culture, royal heritage.</small>
									</div>
								</div>
							</div>
						</div>
				   </div>
					
					
					<div class="item">
						<div class="item-card overflow-hidden mb-0">
							<div class="item-card-desc">
								<a href="varanasi.php"></a>
								<div class="card text-center overflow-hidden mb-0">
									<div class="card-img">
										<img loading="lazy" src="./assets/images/destinations/varanasi.jpg" alt="varanasi" class="cover-image">
									</div>
									<div class="item-card-text text-start">
								       <div class=" d-inline-flex ms-auto">
											<div class="rating-star sm block my-rating-5" data-stars="5s">
											</div> 
										</div>
										<h4 class="mb-2">varanasi</h4>
										<small class="text-white"> <i class="me-3 fe fe-eye"></i> Spiritual hub, Ganges river, ancient temples, mesmerizing rituals.</small>
									</div>
								</div>
							</div>
						</div>
				   </div>
			   		
					 
					 
				</div>
			</div>
	
</section>


<section class="sptb">
	
    <div class="container">
				<div class="section-title center-block text-center">
					<span class="heading-style text-secondary">Social Media</span>
					<h2>Instagram</h2>
					<p>Follow for More Updates.</p>
				</div>
		
		<div class="row"> 
		    <div class="col-lg-12 col-md-6">
				
				<!-- Elfsight Instagram Feed | Untitled Instagram Feed -->
<script src="https://static.elfsight.com/platform/platform.js" async></script>
<div class="elfsight-app-f36f49c8-610c-4215-b589-200d6eb130f8" data-elfsight-app-lazy></div>
				
		    </div>
		</div>
                 
  </div>
	
</section>



<?php

include('./features.php');

include('./testimonials.php');

include('./partners.php');

include('./assistance.php');

include('./map.php');

include('./footer.php');

?>