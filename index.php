<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Form - Bootstrap Dark Theme</title>
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <style>
    /* Minimal custom styles - let Bootstrap handle the rest */
    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #1a1a1a 100%);
      min-height: 100vh;
    }

    .custom-card {
      background: rgba(30, 30, 30, 0.95);
      backdrop-filter: blur(10px);
    }

    .form-control, .form-select {
      background-color: #2a2a2a;
      border-color: #404040;
      color: #ffffff;
    }

    .form-control:focus, .form-select:focus {
      background-color: #2a2a2a;
      border-color: #ffffff;
      color: #ffffff;
      box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.1);
    }

    .form-control::placeholder {
      color: #888888;
    }

    .btn-custom {
      background: linear-gradient(135deg, #333333 0%, #1a1a1a 100%);
      border: 2px solid #ffffff;
      color: #ffffff !important;
    }

    .btn-custom:hover {
      background: linear-gradient(135deg, #ffffff 0%, #f0f0f0 100%);
      color: #1a1a1a !important;
    }

    .btn-custom i {
      color: inherit;
    }
  </style>
</head>

<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-6 col-md-8">
        
        <!-- Header Section -->
        <div class="text-center mb-5 fade-in-delay">
          <i class="bi bi-envelope-fill title-icon"></i>
          <h1 class="display-5 fw-bold mb-3 text-white">Contact Form</h1>
          <p class="lead text-light opacity-75">Send messages directly to any email address</p>
        </div>

        <!-- Contact Form Card -->
        <div class="card custom-card border-0 rounded-4 fade-in">
          <div class="card-body p-4 p-md-5">
            <form action="mail.php" method="post">
              
              <!-- Name Input -->
              <div class="mb-4">
                <label for="name" class="form-label fw-semibold text-white">
                  <i class="bi bi-person-fill me-2"></i>Full Name
                </label>
                <input type="text" class="form-control form-control-lg rounded-3" 
                       id="name" name="name" placeholder="Enter your full name" 
                       tabindex="1" autofocus required>
              </div>

              <!-- Email Input -->
              <div class="mb-4">
                <label for="email" class="form-label fw-semibold text-white">
                  <i class="bi bi-envelope-fill me-2"></i>Recipient's Email
                </label>
                <input type="email" class="form-control form-control-lg rounded-3" 
                       id="email" name="email" placeholder="Enter recipient's email address" 
                       tabindex="2" required>
                <div class="form-text text-white opacity-75">
                  <i class="bi bi-info-circle me-1"></i>
                  The email will be sent to this address
                </div>
              </div>

              <!-- Subject Input -->
              <div class="mb-4">
                <label for="subject" class="form-label fw-semibold text-white">
                  <i class="bi bi-chat-text-fill me-2"></i>Subject
                </label>
                <input type="text" class="form-control form-control-lg rounded-3" 
                       id="subject" name="subject" placeholder="Enter your subject line" 
                       tabindex="3" required>
              </div>

              <!-- Message Textarea -->
              <div class="mb-4">
                <label for="message" class="form-label fw-semibold text-white">
                  <i class="bi bi-pencil-square me-2"></i>Message
                </label>
                <textarea class="form-control rounded-3" id="message" name="message" 
                          rows="6" placeholder="Type your message here..." 
                          tabindex="4" required></textarea>
              </div>

              <!-- Submit Button -->
              <div class="d-grid mb-3">
                <button type="submit" name="send" class="btn btn-custom btn-lg rounded-3">
                  <i class="bi bi-send-fill me-2"></i>Send Message
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- View Emails Button -->
        <div class="text-center mt-4 ">
          <a href="get_email.php" class="btn btn-outline-light btn-lg rounded-3">
            <i class="bi bi-inbox-fill me-2"></i>View Recent Emails
          </a>
        </div>

  

      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>