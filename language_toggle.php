<!-- language_toggle.php -->
<style>
.lang-toggle {
  position: fixed;
  bottom: 20px;
  left: 20px;
  background: #fff;
  border: 2px solid #ccc;
  border-radius: 50px;
  padding: 6px 14px;
  display: flex;
  align-items: center;
  gap: 10px;
  font-family: Arial, sans-serif;
  font-size: 14px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  cursor: pointer;
  transition: all 0.3s ease;
  z-index: 9999;
}
.lang-toggle:hover {
  box-shadow: 0 6px 12px rgba(0,0,0,0.3);
}
.lang-toggle span {
  cursor: pointer;
}
.lang-active {
  background: #0d6efd;
  color: white;
  padding: 4px 10px;
  border-radius: 20px;
}
</style>

<div class="lang-toggle">
  <span class="<?php echo ($_SESSION['lang']=='ms') ? 'lang-active' : ''; ?>" 
        onclick="window.location='?lang=ms'">Malay</span>
  <span class="<?php echo ($_SESSION['lang']=='en') ? 'lang-active' : ''; ?>" 
        onclick="window.location='?lang=en'">English</span>
</div>
