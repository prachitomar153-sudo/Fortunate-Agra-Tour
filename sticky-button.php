<?php include('./header.php'); ?>

    <h1>Welcome to the Enquiry Page</h1>
    <p>This is the specific page where the "Enquire Now" button should appear on mobile.</p>

    <!-- Target div where we will scroll to -->
    <div id="priceTag">
        <h2>Price Information</h2>
        <p>This is the section where the user should land after clicking "Enquire Now".</p>
    </div>

    <!-- Sticky Bottom Bar -->
    <div id="sticky-bar" class="sticky-bar">
        <div class="sticky-content">
            <!-- <div class="price-text">$20.00 <span class="price-small">per adult</span></div>-->
            <button class="enquire-button" onclick="scrollToPrice()">Enquire Now</button>
        </div>
    </div
    
 

<?php include('./footer.php'); ?>