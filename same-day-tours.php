<?php

$categorylink = 'same-day-tours';
$category = 'Same Day Tours';
$title = 'Same Day Tours from Delhi | Fortunate Agra Tours';

$metadescription = 'Explore our curated Same Day Tours from Delhi to Agra, Jaipur, Mathura, and more. Visit the Taj Mahal, Agra Fort & local heritage sites in just one day. Book with Fortunate Agra Tours.';

$metakeywords = 'Same Day Tours, Taj Mahal Tour, Delhi to Agra Tour, Agra Day Trip, One Day Agra Tour, Agra Sightseeing, Taj Mahal Same Day Tour, Delhi Jaipur Same Day Tour, Mathura Vrindavan Day Trip, Private One Day Tours India';

$ogtitle = 'Same Day Tours from Delhi | Fortunate Agra Tours';

$ogdescription = 'Discover India’s iconic landmarks with our Same Day Tours from Delhi. Visit the Taj Mahal, Agra Fort, Jaipur’s palaces, and Mathura-Vrindavan temples in luxury & comfort. Book now!';

$ogimage = 'https://fortunateagratours.com/same-day-tours/same-day-tours.jpg';

$ogurl = 'https://fortunateagratours.com/same-day-tours.php';

$schemmarkup = '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Same Day Tours from Delhi",
  "description": "Fortunate Agra Tours offers a variety of expertly crafted same day trips from Delhi including Agra, Jaipur, Mathura, and more. Experience India heritage in a single day with guided tours and private transport.",
  "url": "https://fortunateagratours.com/same-day-tours.php",
  "numberOfItems": 4,
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "url": "https://fortunateagratours.com/same-day-taj-mahal-tour-by-car.php",
      "name": "Same Day Taj Mahal Tour by Car"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "url": "https://fortunateagratours.com/taj-mahal-sunrise-tour.php",
      "name": "Taj mahal Sunrise Tour"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "url": "https://fortunateagratours.com/luxury-sunrise-taj-mahal-tour.php",
      "name": "Luxury Sunrise Taj Mahal Tour"
    },
    {
      "@type": "ListItem",
      "position": 4,
      "url": "https://fortunateagratours.com/same-day-delhi-tour.php",
      "name": "Same Day Delhi Tour"
    }
  ],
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
		
	<h2>Same Day Tours</h2>
	
	<p>Experience same day taj mahal tour, a journey through history and marvel at the breathtaking beauty of the Taj Mahal, all in just one day.</p>
		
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
                        './same-day-delhi-tour.php'),

                  array('agra-overnight-tour.jpg',
                        'Agra Overnight Tour',
                        'Delhi - Agra - Delhi',
                        './agra-overnight-tour.php'), 
			 
			      array('same-day-varanasi-tour-by-flight-from-delhi.jpg',
                        'Same Day Varanasi Tour from Delhi by Flight',
                        'Delhi - Varanasi',
                        './same-day-varanasi-tour-by-flight-from-delhi.php'),
			 
			 
			 array('delhi-temple-and-spiritual-sites-tour-6-hours.jpg',
                        'Delhi Temples and Spiritual Sites Tour - 6 Hours | Same Day Delhi Tour',
                        'Delhi',
                        './delhi-temple-and-spiritual-sites-tour-6-hours.php')
 
       ); 
 
        for ($i = 0; $i <= ROUND(count($tours)-1); $i++) {
		
		?>
		
        <div class="col-lg-4 col-md-6">
	    <div class="card overflow-hidden">
        <div class="ieh-100">
			
        <div class="item-card9-img w-100">
			
        <div class="item-card9-imgs">
            <img src="./assets/images/<?=$categorylink?>/<?=$tours[$i][0]?>" alt="<?=$tours[$i][2]?>" class="cover-image"> 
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