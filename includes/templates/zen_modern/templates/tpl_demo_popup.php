<div id="popupModal" class="modaldemo">
  <div class="modal-contentdemo">
    <span class="close">&times;</span>
      
    <div class="logo_spanner"> 
    <img src="includes/templates/responsive_classic/images/logo.gif" width="254" height="68" title="Powered by Zen Cart :: The Art of E-Commerce" alt="(image for) Powered by Zen Cart :: The Art of E-Commerce">
    </div>

      <hr style="padding-top:1rem;">
      <h1 class="welcomepopuop">Welcome to the Zen Cart Classic Template Rebuild</h1>
      This website offers a fully responsive showcase of the Zen Cart Classic Template Rebuild, designed to demonstrate how a live e-commerce store would perform across a variety of devices. While you can explore its features and functionality, please note that all content, products, and transactions are for demonstration purposes only.
      Download the template today and customize it for your own online store!<br><br>

      <div class="box-containers">
         <a target="_blank" class="cssButton submit_button button1" href="https://github.com/chadlly2003/zencart_responsive_classic_redesign"> Download Template</a> 
         <a target="_blank" class="cssButton submit_button button2 latestversions" href="https://github.com/zencart/zencart/releases">Download Zen Cart</a> 
      </div>
  
      <ul class="uligngnwm"> 
        <li><a target="_blank" href="https://docs.zen-cart.com/user/" class="height-aligner2">Zen Cart Documentation</a></li>
        
        <li><a target="_blank" href="https://www.zen-cart.com"  class="height-aligner3">Zencart Community Support</a></li>
    </ul>
    <div style="font-size:10px;">Content and Graphics Copyright (c) 2003 - <?php echo date("Y"); ?> Zen Ventures, LLC - all rights reserved Zen Cart® is a Registered Trademark of Zen Ventures, LLC</div>

  </div>
 </div>
<script>
 // When the window loads
window.onload = function() {
  setTimeout(function() {
    var modal = document.getElementById("popupModal");
    var span = document.getElementsByClassName("close")[0];

    // Show the modal
    modal.style.display = "block";

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
      if (event.target == modal) {
        modal.style.display = "none";
      }
    }
  }, 0); // Show the popup after 0ms
}

</script>
 