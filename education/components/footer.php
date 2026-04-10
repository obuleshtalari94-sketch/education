<footer class="footer">
    <style>
    /* Footer Styles */
    .footer {
        background: #2c3e50;
        color: #ecf0f1;
        padding: 60px 0 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin-top: auto;
    }
    
    .footer .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    /* Footer Grid Layout */
    .footer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        margin-bottom: 40px;
    }
    
    /* Footer Sections */
    .footer-section h3 {
        font-size: 1.3rem;
        margin-bottom: 20px;
        color: #ffffff;
    }
    
    .footer-section h3 i {
        color: #4a90e2;
        margin-right: 10px;
    }
    
    .footer-section h4 {
        font-size: 1.1rem;
        margin-bottom: 20px;
        color: #ffffff;
        position: relative;
        padding-bottom: 10px;
    }
    
    .footer-section h4:after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 40px;
        height: 2px;
        background: #4a90e2;
    }
    
    .footer-section p {
        line-height: 1.6;
        margin-bottom: 20px;
        color: #bdc3c7;
    }
    
    /* Footer Links */
    .footer-section ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-section ul li {
        margin-bottom: 12px;
    }
    
    .footer-section ul li a {
        color: #bdc3c7;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
    }
    
    .footer-section ul li a:hover {
        color: #4a90e2;
        transform: translateX(5px);
    }
    
    /* Social Icons */
    .social-icons {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }
    
    .social-icons a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        color: #ffffff;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .social-icons a:hover {
        background: #4a90e2;
        transform: translateY(-3px);
    }
    
    /* Newsletter Form */
    .newsletter-form {
        display: flex;
        margin-top: 15px;
    }
    
    .newsletter-form input {
        flex: 1;
        padding: 12px;
        border: none;
        border-radius: 5px 0 0 5px;
        font-size: 14px;
        outline: none;
    }
    
    .newsletter-form button {
        background: #4a90e2;
        border: none;
        padding: 0 15px;
        border-radius: 0 5px 5px 0;
        color: #ffffff;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    
    .newsletter-form button:hover {
        background: #357abd;
    }
    
    .newsletter-form button i {
        font-size: 16px;
    }
    
    /* Footer Bottom */
    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .copyright p {
        color: #bdc3c7;
        font-size: 14px;
        margin: 0;
    }
    
    .footer-links {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }
    
    .footer-links a {
        color: #bdc3c7;
        text-decoration: none;
        font-size: 14px;
        transition: color 0.3s ease;
    }
    
    .footer-links a:hover {
        color: #4a90e2;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .footer {
            padding: 40px 0 20px;
        }
        
        .footer-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }
        
        .footer-bottom {
            flex-direction: column;
            text-align: center;
        }
        
        .footer-links {
            justify-content: center;
        }
        
        .footer-section h4:after {
            left: 50%;
            transform: translateX(-50%);
        }
        
        .footer-section {
            text-align: center;
        }
        
        .social-icons {
            justify-content: center;
        }
        
        .newsletter-form {
            max-width: 400px;
            margin: 15px auto 0;
        }
    }
    
    @media (min-width: 769px) and (max-width: 1024px) {
        .footer-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }
    }
    
    @media (max-width: 480px) {
        .footer {
            padding: 30px 0 15px;
        }
        
        .footer-section h3 {
            font-size: 1.2rem;
        }
        
        .footer-section h4 {
            font-size: 1rem;
        }
        
        .newsletter-form {
            flex-direction: column;
            gap: 10px;
        }
        
        .newsletter-form input {
            border-radius: 5px;
        }
        
        .newsletter-form button {
            border-radius: 5px;
            padding: 10px;
        }
        
        .footer-links {
            gap: 15px;
        }
        
        .footer-links a {
            font-size: 12px;
        }
        
        .copyright p {
            font-size: 12px;
        }
    }
    </style>
    
    <div class="container">
        <div class="footer-grid">
            <div class="footer-section">
                <h3><i class="fas fa-graduation-cap"></i> Education Equality</h3>
                <p>Bridging the educational gap and providing quality education opportunities for every child, regardless of their background.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="programs.php">Our Programs</a></li>
                    <li><a href="scholarships.php">Scholarships</a></li>
                    <li><a href="success-stories.php">Success Stories</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Get Involved</h4>
                <ul>
                    <li><a href="donate.php">Donate</a></li>
                    <li><a href="volunteer.php">Volunteer</a></li>
                    <li><a href="#">Become a Partner</a></li>
                    <li><a href="#">Corporate Sponsorship</a></li>
                    <li><a href="#">Fundraise</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Newsletter</h4>
                <p>Subscribe to get updates about our programs and impact.</p>
                <form class="newsletter-form" method="POST" action="subscribe.php">
                    <input type="email" name="email" placeholder="Your email address" required>
                    <button type="submit"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> Education Equality Initiative. All rights reserved.</p>
            </div>
            <div class="footer-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Use</a>
                <a href="#">Cookie Policy</a>
                <a href="#">Accessibility</a>
            </div>
        </div>
    </div>
</footer>