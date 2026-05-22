<?php

$categorylink = 'overnight-tours';
$category = 'Overnight Tours';
$title = 'Overnight Tours from Delhi | Fortunate Agra Tours';

$metadescription = 'Book Overnight Tours from Delhi to Agra, Jaipur, and beyond with Fortunate Agra Tours. Experience the Taj Mahal and more with comfortable stays and guided exploration.';

$metakeywords = 'Overnight Tours, Agra Overnight Tour, 2 Days Taj Mahal Tour, Delhi Agra Overnight Trip, Jaipur Overnight Tour, Delhi Agra Jaipur Tour, Taj Mahal 2 Day Tour, Overnight India Tours, Multi-day Agra Tours, Fortunate Agra Tours';

$ogtitle = 'Overnight Tours from Delhi | Fortunate Agra Tours';

$ogdescription = 'Experience India’s charm with Overnight Tours from Delhi. Explore Agra, Jaipur & more with night stays, private transport, and guided sightseeing. Book today!';

$ogimage = 'https://fortunateagratours.com/overnight-tours/overnight-tours-category-banner.jpg';

$ogurl = 'https://fortunateagratours.com/overnight-tours.php';

$schemmarkup = '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Overnight Tours from Delhi",
  "description": "Fortunate Agra Tours offers thoughtfully designed overnight tours from Delhi covering Agra, Jaipur, and more. Enjoy guided sightseeing, private transport, and comfortable accommodations.",
  "url": "https://fortunateagratours.com/overnight-tours.php",
  "numberOfItems": 4,
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "url": "https://fortunateagratours.com/from-delhi-2-days-taj-mahal-and-agra-overnight-tour.php",
      "name": "2 Days Taj Mahal and Agra Overnight Tour"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "url": "https://fortunateagratours.com/agra-overnight-tour.php",
      "name": "Agra Overnight Tour"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "url": "https://fortunateagratours.com/jaipur-overnight-tour-from-delhi.php",
      "name": "Jaipur Overnight Tour from Delhi"
    },
    {
      "@type": "ListItem",
      "position": 4,
      "url": "https://fortunateagratours.com/delhi-agra-overnight-tour.php",
      "name": "Delhi Agra Overnight Tour"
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
		
	<h2>Overnight Tours</h2>
	
	<p>Embark on unforgettable journeys with our captivating overnight tours, where every moment unveils a new adventure and lasting memories await.</p>
		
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
            <img src="./assets/images/<?=$categorylink?>/<?=$tours[$i][0]?>" alt="img" class="cover-image"> 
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