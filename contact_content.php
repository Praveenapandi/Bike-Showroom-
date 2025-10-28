<?php
// contact_content.php - Location Section Content
?>

<!-- Location Section -->
<section id="locations" class="location-section section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center mb-5">
                <h2 class="section-title">Our Locations</h2>
                <p class="lead">Visit our authorized dealerships for personalized service and support</p>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <!-- Location Tabs -->
                <div class="location-tabs">
                    <div class="location-tab active" data-location="annamalai-nagar">Annamalai Nagar</div>
                    <div class="location-tab" data-location="vandigate">Vandigate</div>
                    <div class="location-tab" data-location="bhuvanagiri">Bhuvanagiri</div>
                    <div class="location-tab" data-location="kattumannarkoil">Kattumannarkoil</div>
                </div>
                
                <div class="row">
                    <!-- Location Details -->
                    <div class="col-lg-6 mb-4">
                        <div class="location-card" id="locationDetails">
                            <div class="card-body">
                                <h5 id="locationTitle">Vijai TVS - Annamalai Nagar</h5>
                                <address id="locationAddress">
                                    No 26, Gowtham Complex,<br>
                                    Annamalai Nagar, Sivapuri Main Road<br>
                                    Chidambaram, Cuddalore - 608002
                                </address>
                                
                                <div class="contact-info">
                                    <p><i class="fas fa-map-marker-alt"></i> <strong>Landmark:</strong> Near KVB Bank</p>
                                    <p><i class="fas fa-phone"></i> <strong>Phone:</strong> +917428006723</p>
                                    <p><i class="fas fa-clock"></i> <strong>Hours:</strong> Open until 07:30 PM</p>
                                    <p><i class="fas fa-check-circle"></i> <strong>Services:</strong> Service, Spares, Sales</p>
                                </div>
                                
                                <div class="mt-4">
                                    <a href="#" id="directionsLink" target="_blank" class="btn btn-tvs btn-tvs-outline me-2">
                                        <i class="fas fa-directions me-2"></i> Get Directions
                                    </a>
                                    <a href="tel:+917428006723" class="btn btn-tvs btn-tvs-primary">
                                        <i class="fas fa-phone me-2"></i> Call Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Location Map -->
                    <div class="col-lg-6 mb-4">
                        <div class="location-map h-100" id="locationMap">
                            <iframe id="mapFrame" src="" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>