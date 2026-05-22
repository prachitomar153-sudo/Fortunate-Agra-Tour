<?php

$categorylink = 'popular-tours';
$category = 'Popular Tours';
$title = 'Popular India Tours | Fortunate Agra Tours';

$metadescription = 'Explore the most popular tours in India with Fortunate Agra Tours. Visit iconic destinations like the Taj Mahal, Jaipur, Delhi, and more with curated travel experiences.';

$metakeywords = 'Popular India Tours, Top Tours India, Best Taj Mahal Tours, Delhi Agra Jaipur Tour, India Sightseeing Packages, Most Booked India Tours, Famous Heritage Tours, Agra Jaipur Delhi Trip, Private India Tour, Fortunate Agra Tours';

$ogtitle = 'Popular India Tours | Fortunate Agra Tours';

$ogdescription = 'Book the most popular tours in India with Fortunate Agra Tours. From the Taj Mahal to Jaipur’s palaces, explore culture, heritage, and comfort in every journey.';

$ogimage = 'https://fortunateagratours.com/popular-tours/popular-tours-category-banner.jpg';

$ogurl = 'https://fortunateagratours.com/popular-tours.php';

$schemmarkup = '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Popular Tours in India",
  "description": "Discover the most popular travel experiences with Fortunate Agra Tours, including Taj Mahal visits, Jaipur palaces, Delhi heritage, and more. Perfect for first-time travelers and culture lovers.",
  "url": "https://fortunateagratours.com/popular-tours.php",
  "numberOfItems": 4,
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "url": "https://fortunateagratours.com/luxury-sunrise-taj-mahal-tour.php",
      "name": "Luxury Sunrise Taj Mahal Tour"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "url": "https://fortunateagratours.com/golden-triangle-tour-3-days.php",
      "name": "Golden Triangle Tour 3 Days"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "url": "https://fortunateagratours.com/same-day-jaipur-tour.php",
      "name": "Same Day Jaipur Tour from Delhi"
    },
    {
      "@type": "ListItem",
      "position": 4,
      "url": "https://fortunateagratours.com/from-delhi-2-days-taj-mahal-and-agra-overnight-tour.php",
      "name": "2 Days Taj Mahal and Agra Overnight Tour"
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
		
	<h2>Popular Tours</h2>
	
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