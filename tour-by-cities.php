<?php

$categorylink = 'tour-by-cities';
$category = 'Tour By Cities';
$title = 'Tour By Cities | Fortunate Agra Tours';

$metadescription = 'Book Tour By Cities and beyond with Fortunate Agra Tours. Experience comfortable stays and guided exploration.';

$metakeywords = 'Overnight Tours, Agra Overnight Tour, 2 Days Taj Mahal Tour, Delhi Agra Overnight Trip, Jaipur Overnight Tour, Delhi Agra Jaipur Tour, Taj Mahal 2 Day Tour, Overnight India Tours, Multi-day Agra Tours, Fortunate Agra Tours';

$ogtitle = 'Tour By Cities | Fortunate Agra Tours';

$ogdescription = 'Book Tour By Cities and beyond with Fortunate Agra Tours. Experience comfortable stays and guided exploration.';

$ogimage = 'https://fortunateagratours.com/tour-by-cities/city-tours-category-banner.jpg';

$ogurl = 'https://fortunateagratours.com/tour-by-cities.php';

$schemmarkup = '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Tour By Cities",
  "description": "Book Tour By Cities and beyond with Fortunate Agra Tours. Experience comfortable stays and guided exploration.",
  "url": "https://fortunateagratours.com/tour-by-cities.php",
   
  "provider": {
    "@type": "Organization",
    "name": "Fortunate Agra Tours",
    "url": "https://fortunateagratours.com",
    "telephone": "+91 8077959277",
    "email": "info@fortunateagratours.com",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Fatehabad Rd, Tajganj",
      "addressLocality": "Agra",
      "addressRegion": "Uttar Pradesh",
      "postalCode": "282001",
      "addressCountry": "IN"
    }
  }
}
</script>';

?>


<?php

include('./header.php');

include('./category-banner.php');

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
		
	<h2>Agra</h2>
	
	<p>Tour packages with Agra</p>
		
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
	  array('agra-overnight-tour.jpg',
                        'Agra Overnight Tour',
                        'Delhi - Agra - Delhi',
                        './agra-overnight-tour.php'), 
	 
  array('delhi-and-agra-private-trip-from-delhi-by-car.jpg',
  'From Delhi 2 Days Taj Mahal and Agra Overnight Tour',
  'Delhi - Agra - Delhi',
  './from-delhi-2-days-taj-mahal-and-agra- overnigh-tour.php'),
   
			 
  array('overnight-agra-tour-by-car-from-delhi.jpg',
  'Overnight Agra Tour by Car from Delhi',
  'Delhi - Agra - Delhi',
  './overnight-agra-tour-by-car-from-delhi.php'),
			 
			  array('golden-triangle-tour-3-days.jpg',
								 'Golden Triangle Tour 3 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-3-days.php'),
			 
			               array('golden-triangle-tour-4-days.jpg',
								 'Golden Triangle Tour 4 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-4-days.php'),
			 
                           array('golden-triangle-tour-5-days.jpg',
								 'Golden Triangle Tour 5 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-5-days.php'),
			               
			              array('golden-triangle-tour-6-days.jpg',
								 'Golden Triangle Tour 6 Days',
								 'Delhi - Agra - Fatehpur Sikri - Abhaneri - Jaipur',
								 './golden-triangle-tour-6-days.php'),
			 
			              array('golden-triangle-tour-7-days.jpg',
								 'Golden Triangle Tour 7 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-7-days.php'),
			  
	
                          array('golden-triangle-tour-with-tiger-safari.jpg',
								 'Golden Triangle Tour with Tiger Safari',
								 'Delhi - Agra - Jaipur - Ranthambhore',
								 './golden-triangle-tour-with-tiger-safari.php'),
			 
			                array('golden-triangle-tour-with-mathura-vrindavan.jpg',
								 'Golden Triangle Tour with Mathura & Vrindavan',
								 'Delhi - Agra - Jaipur - Mathura - Vrindavan',
								 './golden-triangle-tour-with-mathura-vrindavan.php'),
			 
			 
			                   array('golden-triangle-tour-with-orcha-khajuraho.jpg',
								 'Golden Triangle Tour with Orcha & Khajuraho',
								 'Delhi - Agra - Jaipur - orcha - Khajuraho',
								 './golden-triangle-tour-with-orcha-khajuraho.php')
 
                        ); 
 
        for ($i = 0; $i <= ROUND(count($tours)-1); $i++) {
		
		?>
		
        <div class="col-lg-4 col-md-6">
	    <div class="card overflow-hidden">
        <div class="ieh-100">
			
        <div class="item-card9-img w-100">
			
        <div class="item-card9-imgs">
            <img src="./assets/images/tour-by-cities/<?=$tours[$i][0]?>" alt="img" class="cover-image"> 
        </div>
        <div class="item-card9-icons">
            <a href="javascript:void(0)" class="item-card9-icons1 wishlist"> <i class="fa fa fa-share"></i></a>
        </div>
        <div class="item-cardreview-absolute bg-warning">
			<i class="fe fe-clock me-1"></i> <?=$category?>
		</div>
			
        </div>
			
		<div class="card border-0 mb-0 br-0">
        <div class="card-body h-100"> <div class="item-card9">
        
			
			<a href="<?=$tours[$i][3]?>" class="text-dark">
			<h4 class="font-weight-semibold2 mt-0 mb-1 leading-normal">
				<?=$tours[$i][1]?>
			</h4>
		</a>
		
			
			
		<div class> Rating: 
            <span class="custom-control-label">
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow me-2"><i class="fa fa-star"></i></span>
			</span>
		</div>
																	
		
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
		
	</div>
				
   </div>
	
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
		
	<h2>Delhi</h2>
	
	<p>Tour packages with Delhi</p>
		
	</div>
 
	<div class="row">
		
		<?php
		
		 $tours = array ( 
			 
	     array('same-day-delhi-tour.jpg',
                        'Same Day Delhi Tour',
                        'Qutub Minar - India Gate - Lotus Temple - Lunch - Red Fort - Jama Masjid - Chandni Chowk ',
                        './same-day-delhi-tour.php'),
			 
	  array('delhi-temple-and-spiritual-sites-tour-6-hours.jpg',
                        'Delhi Temples and Spiritual Sites Tour - 6 Hours | Same Day Delhi Tour',
                        'Delhi',
                        './delhi-temple-and-spiritual-sites-tour-6-hours.php'),
			 
   array('delhi-and-agra-private-trip-from-delhi-by-car.jpg',
  'From Delhi 2 Days Taj Mahal and Agra Overnight Tour',
  'Delhi - Agra - Delhi',
  './from-delhi-2-days-taj-mahal-and-agra- overnigh-tour.php'),
  
  array('2-days-delhi-city-tour-explore-all-in-delhi.jpg',
  '2 Days Delhi City Tour – Explore All in Delhi',
  'Delhi – Old Delhi – New Delhi',
  './2-days-delhi-city-tour-explore-all-in-delhi.php'),
			 
	 
  array('delhi-and-agra-private-trip-from-delhi-by-car.jpg',
  'From Delhi 2 Days Taj Mahal and Agra Overnight Tour',
  'Delhi - Agra - Delhi',
  './from-delhi-2-days-taj-mahal-and-agra- overnigh-tour.php'),
			 
			  array('golden-triangle-tour-3-days.jpg',
								 'Golden Triangle Tour 3 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-3-days.php'),
			 
			               array('golden-triangle-tour-4-days.jpg',
								 'Golden Triangle Tour 4 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-4-days.php'),
			 
                           array('golden-triangle-tour-5-days.jpg',
								 'Golden Triangle Tour 5 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-5-days.php'),
			               
			              array('golden-triangle-tour-6-days.jpg',
								 'Golden Triangle Tour 6 Days',
								 'Delhi - Agra - Fatehpur Sikri - Abhaneri - Jaipur',
								 './golden-triangle-tour-6-days.php'),
			 
			              array('golden-triangle-tour-7-days.jpg',
								 'Golden Triangle Tour 7 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-7-days.php'),
			  
	
                          array('golden-triangle-tour-with-tiger-safari.jpg',
								 'Golden Triangle Tour with Tiger Safari',
								 'Delhi - Agra - Jaipur - Ranthambhore',
								 './golden-triangle-tour-with-tiger-safari.php'),
			 
			                array('golden-triangle-tour-with-mathura-vrindavan.jpg',
								 'Golden Triangle Tour with Mathura & Vrindavan',
								 'Delhi - Agra - Jaipur - Mathura - Vrindavan',
								 './golden-triangle-tour-with-mathura-vrindavan.php'),
			 
			 
			                   array('golden-triangle-tour-with-orcha-khajuraho.jpg',
								 'Golden Triangle Tour with Orcha & Khajuraho',
								 'Delhi - Agra - Jaipur - orcha - Khajuraho',
								 './golden-triangle-tour-with-orcha-khajuraho.php')
   
			    ); 
 
        for ($i = 0; $i <= ROUND(count($tours)-1); $i++) {
		
		?>
		
        <div class="col-lg-4 col-md-6">
	    <div class="card overflow-hidden">
        <div class="ieh-100">
			
        <div class="item-card9-img w-100">
			
        <div class="item-card9-imgs">
            <img src="./assets/images/tour-by-cities/<?=$tours[$i][0]?>" alt="img" class="cover-image"> 
        </div>
        <div class="item-card9-icons">
            <a href="javascript:void(0)" class="item-card9-icons1 wishlist"> <i class="fa fa fa-share"></i></a>
        </div>
        <div class="item-cardreview-absolute bg-warning">
			<i class="fe fe-clock me-1"></i> <?=$category?>
		</div>
			
        </div>
			
		<div class="card border-0 mb-0 br-0">
        <div class="card-body h-100"> <div class="item-card9">
        
			
			<a href="<?=$tours[$i][3]?>" class="text-dark">
			<h4 class="font-weight-semibold2 mt-0 mb-1 leading-normal">
				<?=$tours[$i][1]?>
			</h4>
		</a>
		
			
			
		<div class> Rating: 
            <span class="custom-control-label">
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow me-2"><i class="fa fa-star"></i></span>
			</span>
		</div>
																	
		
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
		
	</div>
				
   </div>
	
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
		
	<h2>Jaipur</h2>
	
	<p>Tour packages with Jaipur</p>
		
	</div>
 
	<div class="row">
		
	 <?php
		
		 $tours = array ( 
			 
	            array('golden-triangle-tour-3-days.jpg',
								 'Golden Triangle Tour 3 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-3-days.php'),
			 
			               array('golden-triangle-tour-4-days.jpg',
								 'Golden Triangle Tour 4 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-4-days.php'),
			 
                           array('golden-triangle-tour-5-days.jpg',
								 'Golden Triangle Tour 5 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-5-days.php'),
			               
			              array('golden-triangle-tour-6-days.jpg',
								 'Golden Triangle Tour 6 Days',
								 'Delhi - Agra - Fatehpur Sikri - Abhaneri - Jaipur',
								 './golden-triangle-tour-6-days.php'),
			 
			              array('golden-triangle-tour-7-days.jpg',
								 'Golden Triangle Tour 7 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-7-days.php'),
			  
	
                          array('golden-triangle-tour-with-tiger-safari.jpg',
								 'Golden Triangle Tour with Tiger Safari',
								 'Delhi - Agra - Jaipur - Ranthambhore',
								 './golden-triangle-tour-with-tiger-safari.php'),
			 
			                array('golden-triangle-tour-with-mathura-vrindavan.jpg',
								 'Golden Triangle Tour with Mathura & Vrindavan',
								 'Delhi - Agra - Jaipur - Mathura - Vrindavan',
								 './golden-triangle-tour-with-mathura-vrindavan.php'),
			 
			 
			                   array('golden-triangle-tour-with-orcha-khajuraho.jpg',
								 'Golden Triangle Tour with Orcha & Khajuraho',
								 'Delhi - Agra - Jaipur - orcha - Khajuraho',
								 './golden-triangle-tour-with-orcha-khajuraho.php')
   
			    ); 
 
        for ($i = 0; $i <= ROUND(count($tours)-1); $i++) {
		
		?>
		
        <div class="col-lg-4 col-md-6">
	    <div class="card overflow-hidden">
        <div class="ieh-100">
			
        <div class="item-card9-img w-100">
			
        <div class="item-card9-imgs">
            <img src="./assets/images/tour-by-cities/<?=$tours[$i][0]?>" alt="img" class="cover-image"> 
        </div>
        <div class="item-card9-icons">
            <a href="javascript:void(0)" class="item-card9-icons1 wishlist"> <i class="fa fa fa-share"></i></a>
        </div>
        <div class="item-cardreview-absolute bg-warning">
			<i class="fe fe-clock me-1"></i> <?=$category?>
		</div>
			
        </div>
			
		<div class="card border-0 mb-0 br-0">
        <div class="card-body h-100"> <div class="item-card9">
        
			
			<a href="<?=$tours[$i][3]?>" class="text-dark">
			<h4 class="font-weight-semibold2 mt-0 mb-1 leading-normal">
				<?=$tours[$i][1]?>
			</h4>
		</a>
		
			
			
		<div class> Rating: 
            <span class="custom-control-label">
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow me-2"><i class="fa fa-star"></i></span>
			</span>
		</div>
																	
		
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
		
	</div>
				
   </div>
	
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
		
	<h2>Khajuraho</h2>
	
	<p>Tour packages with Khajuraho</p>
		
	</div>
 
	<div class="row">
		
	 <?php
		
		 $tours = array ( 
			 
	                   array('golden-triangle-tour-with-orcha-khajuraho.jpg',
								 'Golden Triangle Tour with Orcha & Khajuraho',
								 'Delhi - Agra - Jaipur - orcha - Khajuraho',
								 './golden-triangle-tour-with-orcha-khajuraho.php')
   
			    ); 
 
        for ($i = 0; $i <= ROUND(count($tours)-1); $i++) {
		
		?>
		
        <div class="col-lg-4 col-md-6">
	    <div class="card overflow-hidden">
        <div class="ieh-100">
			
        <div class="item-card9-img w-100">
			
        <div class="item-card9-imgs">
            <img src="./assets/images/tour-by-cities/<?=$tours[$i][0]?>" alt="img" class="cover-image"> 
        </div>
        <div class="item-card9-icons">
            <a href="javascript:void(0)" class="item-card9-icons1 wishlist"> <i class="fa fa fa-share"></i></a>
        </div>
        <div class="item-cardreview-absolute bg-warning">
			<i class="fe fe-clock me-1"></i> <?=$category?>
		</div>
			
        </div>
			
		<div class="card border-0 mb-0 br-0">
        <div class="card-body h-100"> <div class="item-card9">
        
			
			<a href="<?=$tours[$i][3]?>" class="text-dark">
			<h4 class="font-weight-semibold2 mt-0 mb-1 leading-normal">
				<?=$tours[$i][1]?>
			</h4>
		</a>
		
			
			
		<div class> Rating: 
            <span class="custom-control-label">
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow me-2"><i class="fa fa-star"></i></span>
			</span>
		</div>
																	
		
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
		
	</div>
				
   </div>
	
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
		
	<h2>Varanasi</h2>
	
	<p>Tour packages with Varanasi</p>
		
	</div>
 
	<div class="row">
		
	 <?php
		
		 $tours = array ( 
			 
	                    array('same-day-varanasi-tour-by-flight-from-delhi.jpg',
                        'Same Day Varanasi Tour from Delhi by Flight',
                        'Delhi - Varanasi',
                        './same-day-varanasi-tour-by-flight-from-delhi.php')
   
			    ); 
 
        for ($i = 0; $i <= ROUND(count($tours)-1); $i++) {
		
		?>
		
        <div class="col-lg-4 col-md-6">
	    <div class="card overflow-hidden">
        <div class="ieh-100">
			
        <div class="item-card9-img w-100">
			
        <div class="item-card9-imgs">
            <img src="./assets/images/tour-by-cities/<?=$tours[$i][0]?>" alt="img" class="cover-image"> 
        </div>
        <div class="item-card9-icons">
            <a href="javascript:void(0)" class="item-card9-icons1 wishlist"> <i class="fa fa fa-share"></i></a>
        </div>
        <div class="item-cardreview-absolute bg-warning">
			<i class="fe fe-clock me-1"></i> <?=$category?>
		</div>
			
        </div>
			
		<div class="card border-0 mb-0 br-0">
        <div class="card-body h-100"> <div class="item-card9">
        
			
			<a href="<?=$tours[$i][3]?>" class="text-dark">
			<h4 class="font-weight-semibold2 mt-0 mb-1 leading-normal">
				<?=$tours[$i][1]?>
			</h4>
		</a>
		
			
			
		<div class> Rating: 
            <span class="custom-control-label">
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow me-2"><i class="fa fa-star"></i></span>
			</span>
		</div>
																	
		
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
		
	</div>
				
   </div>
	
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
		
	<h2>Ranthambore</h2>
	
	<p>Tour packages with Ranthambore</p>
		
	</div>
 
	<div class="row">
		
	 <?php
		
		 $tours = array ( 
			 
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
            <img src="./assets/images/tour-by-cities/<?=$tours[$i][0]?>" alt="img" class="cover-image"> 
        </div>
        <div class="item-card9-icons">
            <a href="javascript:void(0)" class="item-card9-icons1 wishlist"> <i class="fa fa fa-share"></i></a>
        </div>
        <div class="item-cardreview-absolute bg-warning">
			<i class="fe fe-clock me-1"></i> <?=$category?>
		</div>
			
        </div>
			
		<div class="card border-0 mb-0 br-0">
        <div class="card-body h-100"> <div class="item-card9">
        
			
			<a href="<?=$tours[$i][3]?>" class="text-dark">
			<h4 class="font-weight-semibold2 mt-0 mb-1 leading-normal">
				<?=$tours[$i][1]?>
			</h4>
		</a>
		
			
			
		<div class> Rating: 
            <span class="custom-control-label">
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow me-2"><i class="fa fa-star"></i></span>
			</span>
		</div>
																	
		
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
		
	</div>
				
   </div>
	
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
		
	<h2>Mathura</h2>
	
	<p>Tour packages with Mathura</p>
		
	</div>
 
	<div class="row">
		
	 <?php
		
		 $tours = array ( 
			 
	                 array('golden-triangle-tour-with-mathura-vrindavan.jpg',
								 'Golden Triangle Tour with Mathura & Vrindavan',
								 'Delhi - Agra - Jaipur - Mathura - Vrindavan',
								 './golden-triangle-tour-with-mathura-vrindavan.php')
   
			    ); 
 
        for ($i = 0; $i <= ROUND(count($tours)-1); $i++) {
		
		?>
		
        <div class="col-lg-4 col-md-6">
	    <div class="card overflow-hidden">
        <div class="ieh-100">
			
        <div class="item-card9-img w-100">
			
        <div class="item-card9-imgs">
            <img src="./assets/images/tour-by-cities/<?=$tours[$i][0]?>" alt="img" class="cover-image"> 
        </div>
        <div class="item-card9-icons">
            <a href="javascript:void(0)" class="item-card9-icons1 wishlist"> <i class="fa fa fa-share"></i></a>
        </div>
        <div class="item-cardreview-absolute bg-warning">
			<i class="fe fe-clock me-1"></i> <?=$category?>
		</div>
			
        </div>
			
		<div class="card border-0 mb-0 br-0">
        <div class="card-body h-100"> <div class="item-card9">
        
			
			<a href="<?=$tours[$i][3]?>" class="text-dark">
			<h4 class="font-weight-semibold2 mt-0 mb-1 leading-normal">
				<?=$tours[$i][1]?>
			</h4>
		</a>
		
			
			
		<div class> Rating: 
            <span class="custom-control-label">
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow me-2"><i class="fa fa-star"></i></span>
			</span>
		</div>
																	
		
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
		
	</div>
				
   </div>
	
</section>

<?php

//include('./features.php');

//include('./testimonials.php');

//include('./partners.php');

include('./assistance.php');

include('./map.php');

include('./footer.php');

?>