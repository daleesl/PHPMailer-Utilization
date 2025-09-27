<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recent Emails</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
        
        .email-item {
            background: rgba(42, 42, 42, 0.8);
            transition: all 0.3s ease;
        }
        
        .email-item:hover {
            transform: translateY(-2px);
            background: rgba(50, 50, 50, 0.9);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                
                <!-- Back Button -->
                <div class="text-center mb-4 fade-in">
                    <a href="index.php" class="btn btn-outline-light btn-lg rounded-3">
                        <i class="bi bi-arrow-left me-2"></i>Back to Contact Form
                    </a>
                </div>

                <!-- Header Section -->
                <div class="text-center mb-5 fade-in-delay">
                    <i class="bi bi-inbox-fill title-icon"></i>
                    <h1 class="display-5 fw-bold mb-3 text-white">Recent Emails</h1>
                    <p class="lead text-white opacity-75">Your latest received messages</p>
                </div>

                <!-- Emails Container -->
                <div class="custom-card border-0 rounded-4 fade-in">
                    <div class="card-body p-4">
                        <?php
                        // Configuration
                        $mailbox = '{imap.gmail.com:993/imap/ssl}INBOX';
                        $username = 'daleandrewslee@gmail.com';
                        $password = 'bkkskqjiievunmkx'; // Use App Password, NOT your Gmail password

                        // Connect to mailbox
                        $inbox = imap_open($mailbox, $username, $password) or die('Cannot connect to Gmail: ' . imap_last_error());

                        // Search for all emails
                        $emails = imap_search($inbox, 'ALL');

                        if ($emails) {
                            // Sort by most recent first
                            rsort($emails);
                            
                            echo '<div class="d-flex align-items-center mb-4">';
                            echo '<h3 class="mb-0 me-3 text-white"><i class="bi bi-envelope-fill me-2"></i>Inbox</h3>';
                            echo '<span class="badge bg-secondary text-white rounded-pill">' . min(count($emails), 5) . ' messages</span>';
                            echo '</div>';
                            
                            // Set timezone to Philippines
                            date_default_timezone_set('Asia/Manila');
                            
                            // Display top 5 emails
                            $count = 0;
                            foreach ($emails as $email_number) {
                                $overview = imap_fetch_overview($inbox, $email_number, 0)[0];
                                $subject = isset($overview->subject) ? htmlspecialchars($overview->subject) : '(No Subject)';
                                $from    = htmlspecialchars($overview->from);
                                
                                // Convert to Philippines time
                                $timestamp = strtotime($overview->date);
                                $philippines_date = date('D, d M Y H:i:s +0800', $timestamp);
                                
                                echo '<div class="email-item rounded-3 p-4 mb-3">';
                                echo '<div class="text-white">';
                                echo '<strong>Subject:</strong> ' . $subject . '<br>';
                                echo '<strong>From:</strong> ' . $from . '<br>';
                                echo '<strong>Date:</strong> ' . $philippines_date;
                                echo '</div>';
                                echo '</div>';
                                
                                $count++;
                                if ($count >= 5) break;
                            }
                            
                        } else {
                            echo '<div class="text-center py-5">';
                            echo '<i class="bi bi-inbox text-white opacity-50" style="font-size: 4rem;"></i>';
                            echo '<h4 class="mb-3 text-white">No emails found</h4>';
                            echo '<p class="mb-0 text-white opacity-75">Your inbox is currently empty.</p>';
                            echo '</div>';
                        }

                        // Close connection
                        imap_close($inbox);
                        ?>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>