<?php
// This is the file that contains the data for the emergency modal shown on the public site
?>
<div id="emergencyModal" class="emergency-modal-overlay">
    <div class="emergency-modal">
        <span class="close-btn" onclick="document.getElementById('emergencyModal').style.display='none'">&times;</span>
        <header class="modal-header">
            <i class="fas fa-exclamation-triangle"></i>
            <h3>Emergency Hotlines</h3>
            <p>Important contact numbers for emergencies in San Pablo City</p>
        </header>

        <div class="report-emergency-box">
            <h4>Report an Emergency</h4>
            <p>Need immediate assistance? Report your non-life threatening emergency here.</p>
            <a href="report_emergency.php" class="report-link">Report</a>
        </div>

        <div class="hotline-category">
            <span class="category-title police-color">POLICE</span>
            <div class="hotline-contact">
                <p class="agency-name">San Pablo City Police Station</p>
                <div class="contact-info">
                    <span class="number">(049) 562-2222</span>
                    <a href="tel:+63495622222" class="call-btn">Call</a>
                </div>
            </div>
            <div class="hotline-contact">
                <p class="agency-name">Philippine National Police Emergency</p>
                <div class="contact-info">
                    <span class="number">911</span>
                    <a href="tel:911" class="call-btn">Call</a>
                </div>
            </div>
        </div>

        <div class="hotline-category">
            <span class="category-title fire-color">FIRE</span>
            <div class="hotline-contact">
                <p class="agency-name">Bureau of Fire Protection - San Pablo</p>
                <div class="contact-info">
                    <span class="number">(049) 562-3333</span>
                    <a href="tel:+63495623333" class="call-btn">Call</a>
                </div>
            </div>
        </div>

        <div class="hotline-category">
            <span class="category-title medical-color">MEDICAL</span>
            <div class="hotline-contact">
                <p class="agency-name">San Pablo City Hospital</p>
                <div class="contact-info">
                    <span class="number">(049) 562-4444</span>
                    <a href="tel:+63495624444" class="call-btn">Call</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Script to open the modal 
    document.addEventListener('DOMContentLoaded', function() {
        const emergencyLink = document.querySelector('.emergency-link'); 
        const emergencyModal = document.getElementById('emergencyModal');

        if (emergencyLink && emergencyModal) {
            emergencyLink.addEventListener('click', function(e) {
                e.preventDefault();
                emergencyModal.style.display = 'flex'; 
            });
        }
    });
</script>