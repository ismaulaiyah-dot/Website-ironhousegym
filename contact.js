// contact.js - Fixed Version
console.log('🔵 contact.js loaded!');

document.addEventListener('DOMContentLoaded', function() {
  console.log('🔵 DOM Content Loaded');

  // Set current year
  const yearElement = document.getElementById('year');
  if (yearElement) {
    yearElement.textContent = new Date().getFullYear();
    console.log('✅ Year set:', new Date().getFullYear());
  }

  // Get form elements
  const contactForm = document.getElementById('contact-form');
  const notification = document.getElementById('form-notification');
  const submitBtn = document.getElementById('submit-btn');

  console.log('🔍 Elements found:', {
    contactForm: !!contactForm,
    notification: !!notification,
    submitBtn: !!submitBtn
  });

  // Check if elements exist
  if (!contactForm || !notification || !submitBtn) {
    console.error('❌ Form elements not found!');
    return;
  }

  // Form validation state
  let isFormValid = false;

  // Validate form function
  function validateForm() {
    const name = document.getElementById('name');
    const email = document.getElementById('email');
    const subject = document.getElementById('subject');
    const message = document.getElementById('message');
    
    let isValid = true;
    
    // Validate Name (min 3 characters)
    if (!name.value.trim() || name.value.trim().length < 3) {
      name.classList.add('error');
      document.getElementById('error-name').classList.add('show');
      isValid = false;
    } else {
      name.classList.remove('error');
      document.getElementById('error-name').classList.remove('show');
    }
    
    // Validate Email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email.value.trim() || !emailRegex.test(email.value.trim())) {
      email.classList.add('error');
      document.getElementById('error-email').classList.add('show');
      isValid = false;
    } else {
      email.classList.remove('error');
      document.getElementById('error-email').classList.remove('show');
    }
    
    // Validate Subject (min 5 characters)
    if (!subject.value.trim() || subject.value.trim().length < 5) {
      subject.classList.add('error');
      document.getElementById('error-subject').classList.add('show');
      isValid = false;
    } else {
      subject.classList.remove('error');
      document.getElementById('error-subject').classList.remove('show');
    }
    
    // Validate Message (min 10 characters)
    if (!message.value.trim() || message.value.trim().length < 10) {
      message.classList.add('error');
      document.getElementById('error-message').classList.add('show');
      isValid = false;
    } else {
      message.classList.remove('error');
      document.getElementById('error-message').classList.remove('show');
    }
    
    isFormValid = isValid;
    submitBtn.disabled = !isValid;
    
    console.log('🔍 Form valid:', isValid);
    return isValid;
  }

  // Real-time validation on input
  document.getElementById('name').addEventListener('input', validateForm);
  document.getElementById('email').addEventListener('input', validateForm);
  document.getElementById('subject').addEventListener('input', validateForm);
  document.getElementById('message').addEventListener('input', validateForm);

  console.log('✅ Event listeners attached');

  // Form submission handler
  contactForm.addEventListener('submit', function(e) {
    e.preventDefault();
    console.log('🔵 Form submitted!');
    
    // Final validation before submit
    if (!validateForm()) {
      console.log('❌ Validation failed');
      const firstError = document.querySelector('.error');
      if (firstError) {
        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        firstError.focus();
      }
      return;
    }

    console.log('✅ Validation passed');

    // Show loading state
    submitBtn.disabled = true;
    submitBtn.textContent = '⏳ Mengirim Pesan...';
    notification.style.display = 'none';

    // Prepare form data
    const formData = new FormData();
    formData.append('name', document.getElementById('name').value.trim());
    formData.append('email', document.getElementById('email').value.trim());
    formData.append('subject', document.getElementById('subject').value.trim());
    formData.append('message', document.getElementById('message').value.trim());

    console.log('📤 Sending data:', {
      name: document.getElementById('name').value.trim(),
      email: document.getElementById('email').value.trim(),
      subject: document.getElementById('subject').value.trim(),
      message: document.getElementById('message').value.trim()
    });

    // Send data to PHP backend
    fetch('contact_process.php', {
      method: 'POST',
      body: formData
    })
    .then(response => {
      console.log('📥 Response received:', response);
      console.log('Response status:', response.status);
      console.log('Response ok:', response.ok);
      
      // Check if response is ok
      if (!response.ok) {
        throw new Error('Network response was not ok: ' + response.status);
      }
      return response.text(); // Ubah ke text dulu untuk debug
    })
    .then(text => {
      console.log('📄 Raw response:', text);
      
      // Parse JSON
      let data;
      try {
        data = JSON.parse(text);
        console.log('✅ Parsed JSON:', data);
      } catch (e) {
        console.error('❌ JSON parse error:', e);
        console.error('Response text:', text);
        throw new Error('Invalid JSON response: ' + text.substring(0, 200));
      }
      
      if (data.success) {
        // Show success notification dengan style lebih menarik
        notification.className = 'success';
        notification.style.display = 'block'; // FORCE DISPLAY
        notification.innerHTML = `
          <div class="icon">✅</div>
          <div class="title">Pesan Berhasil Terkirim!</div>
          <div class="message">
            Terima kasih telah menghubungi <strong>Iron House Gym</strong>.<br>
            Pesan Anda telah kami terima dan akan segera kami proses.<br><br>
            <small style="color: #155724;">
              📧 Tim kami akan merespons pesan Anda melalui email dalam 1x24 jam.<br>
              Mohon pastikan email Anda aktif untuk menerima balasan dari kami.
            </small>
          </div>
        `;
        
        // Reset form
        contactForm.reset();
        submitBtn.disabled = true;
        console.log('✅ Success! Form reset');
        
        // Play sound notification (opsional)
        playNotificationSound();
        
      } else {
        // Show error notification
        notification.className = 'error';
        notification.style.display = 'block'; // FORCE DISPLAY
        notification.innerHTML = `
          <div class="icon">❌</div>
          <div class="title">Gagal Mengirim Pesan!</div>
          <div class="message">${data.message}</div>
        `;
        submitBtn.disabled = false;
        console.log('❌ Failed:', data.message);
      }
      
      // Reset button text
      submitBtn.textContent = 'Kirim Pesan';
      
      // Scroll to notification
      notification.scrollIntoView({ behavior: 'smooth', block: 'center' });
      
      // Hide notification after 7 seconds (lebih lama untuk dibaca)
      setTimeout(() => {
        notification.style.display = 'none';
      }, 7000);
    })
    .catch(error => {
      console.error('❌ Fetch Error:', error);
      
      // Show error notification
      notification.className = 'error';
      notification.style.display = 'block'; // FORCE DISPLAY
      notification.innerHTML = `
        <div class="icon">⚠️</div>
        <div class="title">Terjadi Kesalahan!</div>
        <div class="message">${error.message}<br><small>Lihat console untuk detail.</small></div>
      `;
      
      submitBtn.textContent = 'Kirim Pesan';
      submitBtn.disabled = false;
      
      notification.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
  });

  // Function untuk play notification sound (opsional)
  function playNotificationSound() {
    try {
      // Buat audio notification sederhana
      const audioContext = new (window.AudioContext || window.webkitAudioContext)();
      const oscillator = audioContext.createOscillator();
      const gainNode = audioContext.createGain();
      
      oscillator.connect(gainNode);
      gainNode.connect(audioContext.destination);
      
      oscillator.frequency.value = 800;
      oscillator.type = 'sine';
      
      gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
      gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
      
      oscillator.start(audioContext.currentTime);
      oscillator.stop(audioContext.currentTime + 0.5);
    } catch (e) {
      // Jika gagal play sound, skip saja
      console.log('Sound notification tidak tersedia');
    }
  }

  // Initial validation check
  validateForm();
  console.log('✅ Initial validation done');
});