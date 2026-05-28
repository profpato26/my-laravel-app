<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmailTemplate;

class EmailTemplateController extends Controller
{
    public function index()
    {
        $templates = EmailTemplate::all();
        
        $premadeTemplates = [
            [
                'id' => 'modern-blue-1col',
                'name' => 'Modern Blue (1 Column)',
                'thumbnail' => 'linear-gradient(135deg, #1a237e, #00d2ff)',
                'layout' => 'single',
                'category' => 'business',
                'html' => $this->getModernBlueTemplate('single'),
            ],
            [
                'id' => 'modern-blue-2col',
                'name' => 'Modern Blue (2 Columns)',
                'thumbnail' => 'linear-gradient(135deg, #1a237e, #00d2ff)',
                'layout' => 'double',
                'category' => 'business',
                'html' => $this->getModernBlueTemplate('double'),
            ],
            [
                'id' => 'gradient-purple-1col',
                'name' => 'Gradient Purple (1 Column)',
                'thumbnail' => 'linear-gradient(135deg, #8a2be2, #ff0080)',
                'layout' => 'single',
                'category' => 'marketing',
                'html' => $this->getGradientPurpleTemplate('single'),
            ],
            [
                'id' => 'gradient-purple-2col',
                'name' => 'Gradient Purple (2 Columns)',
                'thumbnail' => 'linear-gradient(135deg, #8a2be2, #ff0080)',
                'layout' => 'double',
                'category' => 'marketing',
                'html' => $this->getGradientPurpleTemplate('double'),
            ],
            [
                'id' => 'clean-white-1col',
                'name' => 'Clean White (1 Column)',
                'thumbnail' => '#ffffff',
                'layout' => 'single',
                'category' => 'minimal',
                'html' => $this->getCleanWhiteTemplate('single'),
            ],
            [
                'id' => 'clean-white-2col',
                'name' => 'Clean White (2 Columns)',
                'thumbnail' => '#ffffff',
                'layout' => 'double',
                'category' => 'minimal',
                'html' => $this->getCleanWhiteTemplate('double'),
            ],
            [
                'id' => 'dark-mode-1col',
                'name' => 'Dark Mode (1 Column)',
                'thumbnail' => '#0a0e27',
                'layout' => 'single',
                'category' => 'tech',
                'html' => $this->getDarkModeTemplate('single'),
            ],
            [
                'id' => 'dark-mode-2col',
                'name' => 'Dark Mode (2 Columns)',
                'thumbnail' => '#0a0e27',
                'layout' => 'double',
                'category' => 'tech',
                'html' => $this->getDarkModeTemplate('double'),
            ],
            [
                'id' => 'warm-orange-1col',
                'name' => 'Warm Orange (1 Column)',
                'thumbnail' => 'linear-gradient(135deg, #ff6b6b, #feca57)',
                'layout' => 'single',
                'category' => 'promo',
                'html' => $this->getWarmOrangeTemplate('single'),
            ],
            [
                'id' => 'warm-orange-2col',
                'name' => 'Warm Orange (2 Columns)',
                'thumbnail' => 'linear-gradient(135deg, #ff6b6b, #feca57)',
                'layout' => 'double',
                'category' => 'promo',
                'html' => $this->getWarmOrangeTemplate('double'),
            ],
            [
                'id' => 'green-nature-1col',
                'name' => 'Green Nature (1 Column)',
                'thumbnail' => 'linear-gradient(135deg, #00ff88, #00d2ff)',
                'layout' => 'single',
                'category' => 'eco',
                'html' => $this->getGreenNatureTemplate('single'),
            ],
            [
                'id' => 'green-nature-2col',
                'name' => 'Green Nature (2 Columns)',
                'thumbnail' => 'linear-gradient(135deg, #00ff88, #00d2ff)',
                'layout' => 'double',
                'category' => 'eco',
                'html' => $this->getGreenNatureTemplate('double'),
            ],
        ];

        return view('email-templates', compact('templates', 'premadeTemplates'));
    }

    private function getModernBlueTemplate($layout)
    {
        $columns = $layout === 'double' ? '
            <tr>
                <td style="padding: 20px;">
                    <h3 style="color: #1a237e; margin: 0 0 15px 0; font-size: 20px;">Feature 1</h3>
                    <p style="color: #666; margin: 0; line-height: 1.6;">Highlight your first key benefit or product feature here. Make it compelling and informative.</p>
                </td>
                <td style="padding: 20px;">
                    <h3 style="color: #1a237e; margin: 0 0 15px 0; font-size: 20px;">Feature 2</h3>
                    <p style="color: #666; margin: 0; line-height: 1.6;">Highlight your second key benefit or product feature here. Make it compelling and informative.</p>
                </td>
            </tr>
        ' : '
            <tr>
                <td style="padding: 30px;">
                    <h3 style="color: #1a237e; margin: 0 0 15px 0; font-size: 24px;">What\'s Inside</h3>
                    <p style="color: #666; margin: 0 0 15px 0; line-height: 1.8;">This is where your main content goes. Write engaging copy that captures your readers attention and delivers your message effectively.</p>
                    <p style="color: #666; margin: 0 0 15px 0; line-height: 1.8;">Add another paragraph to provide more details about your product, service, or offer. Include key information that helps your audience understand the value you provide.</p>
                    <ul style="color: #666; margin: 0; padding-left: 20px;">
                        <li style="margin-bottom: 10px;">Key benefit or feature one</li>
                        <li style="margin-bottom: 10px;">Key benefit or feature two</li>
                        <li style="margin-bottom: 10px;">Key benefit or feature three</li>
                    </ul>
                </td>
            </tr>
        ';

        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body style="margin: 0; padding: 0; font-family: Poppins, sans-serif; background-color: #f5f5f5;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background: #f5f5f5;">
        <!-- Header -->
        <tr>
            <td style="background: linear-gradient(135deg, #1a237e, #00d2ff); padding: 40px 30px;">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 32px; font-weight: 700;">Your Brand Name</h1>
                            <p style="color: rgba(255,255,255,0.8); margin: 10px 0 0 0; font-size: 16px;">Compelling Tagline Goes Here</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- Main Content -->
        <tr>
            <td style="background: #ffffff; padding: 0;">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
                    ' . $columns . '
                </table>
            </td>
        </tr>
        <!-- CTA Button -->
        <tr>
            <td style="background: #ffffff; padding: 20px 30px 40px; text-align: center;">
                <a href="#" style="background: linear-gradient(135deg, #00d2ff, #8a2be2); color: #ffffff; padding: 15px 40px; text-decoration: none; border-radius: 30px; font-weight: 600; display: inline-block;">Get Started Today</a>
            </td>
        </tr>
        <!-- Footer -->
        <tr>
            <td style="background: #1a237e; padding: 30px;">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
                    <tr>
                        <td style="text-align: center;">
                            <p style="color: rgba(255,255,255,0.7); margin: 0 0 10px 0; font-size: 14px;">Your Company Name • 123 Business Street, City, Country</p>
                            <p style="color: rgba(255,255,255,0.7); margin: 0 0 10px 0; font-size: 14px;">
                                <a href="#" style="color: #00d2ff; text-decoration: none;">Unsubscribe</a> | 
                                <a href="#" style="color: #00d2ff; text-decoration: none;">Privacy Policy</a> | 
                                <a href="#" style="color: #00d2ff; text-decoration: none;">Contact Us</a>
                            </p>
                            <p style="color: rgba(255,255,255,0.5); margin: 10px 0 0 0; font-size: 12px;">© 2026 Your Company. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
    }

    private function getGradientPurpleTemplate($layout)
    {
        $columns = $layout === 'double' ? '
            <tr>
                <td style="padding: 30px; background: rgba(138, 43, 226, 0.05);">
                    <h3 style="color: #8a2be2; margin: 0 0 15px 0; font-size: 20px;">🎯 Special Offer</h3>
                    <p style="color: #666; margin: 0; line-height: 1.6;">Get 50% off your first order. Limited time offer - dont miss out!</p>
                </td>
                <td style="padding: 30px; background: rgba(255, 0, 128, 0.05);">
                    <h3 style="color: #ff0080; margin: 0 0 15px 0; font-size: 20px;">🔥 Limited Time</h3>
                    <p style="color: #666; margin: 0; line-height: 1.6;">This exclusive deal expires soon. Order now while supplies last!</p>
                </td>
            </tr>
        ' : '
            <tr>
                <td style="padding: 40px;">
                    <h2 style="color: #8a2be2; margin: 0 0 20px 0; font-size: 28px; text-align: center;">🎉 Special Announcement!</h2>
                    <p style="color: #666; margin: 0 0 20px 0; line-height: 1.8; text-align: center;">We are thrilled to share some exciting news with you! Our team has been working hard to bring you amazing new features and exclusive offers.</p>
                    <div style="background: linear-gradient(135deg, #8a2be2, #ff0080); padding: 20px; border-radius: 15px; text-align: center; margin: 20px 0;">
                        <p style="color: #ffffff; margin: 0; font-size: 18px; font-weight: 600;">Special Offer: 50% OFF</p>
                        <p style="color: rgba(255,255,255,0.8); margin: 10px 0 0 0; font-size: 14px;">Use code: SPECIAL50</p>
                    </div>
                </td>
            </tr>
        ';

        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body style="margin: 0; padding: 0; font-family: Poppins, sans-serif; background: linear-gradient(135deg, #fce4ec, #e1bee7);">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td style="background: linear-gradient(135deg, #8a2be2, #ff0080); padding: 50px 30px;">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 36px; font-weight: 800;">✨ Exclusive Offer</h1>
                            <p style="color: rgba(255,255,255,0.9); margin: 15px 0 0 0; font-size: 18px;">Dont miss this incredible deal!</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="background: #ffffff; padding: 0;">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
                    ' . $columns . '
                </table>
            </td>
        </tr>
        <tr>
            <td style="background: #ffffff; padding: 20px 30px 40px; text-align: center;">
                <a href="#" style="background: linear-gradient(135deg, #8a2be2, #ff0080); color: #ffffff; padding: 18px 50px; text-decoration: none; border-radius: 50px; font-weight: 700; font-size: 18px; display: inline-block;">Claim Your Offer Now!</a>
            </td>
        </tr>
        <tr>
            <td style="background: linear-gradient(135deg, #8a2be2, #ff0080); padding: 30px;">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
                    <tr>
                        <td style="text-align: center;">
                            <p style="color: rgba(255,255,255,0.8); margin: 0 0 10px 0;">Follow us on social media</p>
                            <p style="color: rgba(255,255,255,0.6); margin: 0; font-size: 12px;">© 2026 Brand Name. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
    }

    private function getCleanWhiteTemplate($layout)
    {
        $columns = $layout === 'double' ? '
            <tr>
                <td style="padding: 30px; border-right: 1px solid #eee;">
                    <img src="https://via.placeholder.com/200x150/1a237e/ffffff?text=Image+1" alt="Feature" style="width: 100%; max-width: 200px; border-radius: 8px;">
                    <h3 style="color: #1a237e; margin: 15px 0 10px 0;">Feature One</h3>
                    <p style="color: #666; margin: 0; line-height: 1.6;">Description of your first feature goes here.</p>
                </td>
                <td style="padding: 30px;">
                    <img src="https://via.placeholder.com/200x150/00d2ff/ffffff?text=Image+2" alt="Feature" style="width: 100%; max-width: 200px; border-radius: 8px;">
                    <h3 style="color: #1a237e; margin: 15px 0 10px 0;">Feature Two</h3>
                    <p style="color: #666; margin: 0; line-height: 1.6;">Description of your second feature goes here.</p>
                </td>
            </tr>
        ' : '
            <tr>
                <td style="padding: 50px 40px;">
                    <h2 style="color: #1a237e; margin: 0 0 25px 0; font-size: 32px; text-align: center; font-weight: 300;">Welcome to Our Newsletter</h2>
                    <p style="color: #666; margin: 0 0 20px 0; line-height: 1.8; text-align: center; font-size: 16px;">Thank you for subscribing to our newsletter. We are excited to have you join our community!</p>
                    <p style="color: #666; margin: 0 0 20px 0; line-height: 1.8; text-align: center;">Stay tuned for the latest updates, exclusive offers, and valuable content delivered straight to your inbox.</p>
                </td>
            </tr>
        ';

        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body style="margin: 0; padding: 0; font-family: Poppins, sans-serif; background: #ffffff;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td style="border-bottom: 3px solid #1a237e; padding: 30px;">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
                    <tr>
                        <td style="text-align: left;">
                            <h2 style="color: #1a237e; margin: 0; font-size: 24px; font-weight: 600;">BrandName</h2>
                        </td>
                        <td style="text-align: right;">
                            <span style="color: #666; font-size: 14px;">April 2026</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding: 0;">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
                    ' . $columns . '
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding: 30px; text-align: center;">
                <a href="#" style="background: #1a237e; color: #ffffff; padding: 14px 35px; text-decoration: none; border-radius: 5px; font-weight: 500; display: inline-block;">Learn More</a>
            </td>
        </tr>
        <tr>
            <td style="background: #f8f9fa; padding: 30px; border-top: 1px solid #eee;">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
                    <tr>
                        <td style="text-align: center;">
                            <p style="color: #999; margin: 0 0 10px 0; font-size: 13px;">123 Street Name, City, Country | hello@brandname.com</p>
                            <p style="color: #ccc; margin: 0; font-size: 12px;">
                                <a href="#" style="color: #1a237e; text-decoration: none;">Privacy</a> | 
                                <a href="#" style="color: #1a237e; text-decoration: none;">Terms</a> | 
                                <a href="#" style="color: #1a237e; text-decoration: none;">Unsubscribe</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
    }

    private function getDarkModeTemplate($layout)
    {
        $columns = $layout === 'double' ? '
            <tr>
                <td style="padding: 30px; background: rgba(255,255,255,0.05);">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #00d2ff, #8a2be2); border-radius: 50%; margin: 0 auto 20px;"></div>
                    <h3 style="color: #ffffff; margin: 0 0 10px 0; text-align: center;">Feature One</h3>
                    <p style="color: rgba(255,255,255,0.6); margin: 0; text-align: center; line-height: 1.6;">Amazing feature description goes here.</p>
                </td>
                <td style="padding: 30px; background: rgba(255,255,255,0.05);">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #8a2be2, #ff0080); border-radius: 50%; margin: 0 auto 20px;"></div>
                    <h3 style="color: #ffffff; margin: 0 0 10px 0; text-align: center;">Feature Two</h3>
                    <p style="color: rgba(255,255,255,0.6); margin: 0; text-align: center; line-height: 1.6;">Another great feature description here.</p>
                </td>
            </tr>
        ' : '
            <tr>
                <td style="padding: 50px;">
                    <h2 style="color: #ffffff; margin: 0 0 25px 0; font-size: 30px; text-align: center;">Welcome to the Future</h2>
                    <p style="color: rgba(255,255,255,0.7); margin: 0 0 20px 0; line-height: 1.8; text-align: center; font-size: 16px;">Experience the next generation of innovation with our cutting-edge solutions.</p>
                    <p style="color: rgba(255,255,255,0.6); margin: 0; line-height: 1.8; text-align: center;">Join thousands of satisfied customers who have transformed their workflow with our platform.</p>
                </td>
            </tr>
        ';

        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body style="margin: 0; padding: 0; font-family: Poppins, sans-serif; background: #0a0e27;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td style="background: linear-gradient(135deg, #0a0e27, #1a237e); padding: 40px;">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 28px; font-weight: 700;">🚀 TechBrand</h1>
                            <p style="color: rgba(255,255,255,0.6); margin: 10px 0 0 0;">Innovating Tomorrow</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="background: #0d1b2a; padding: 0;">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
                    ' . $columns . '
                </table>
            </td>
        </tr>
        <tr>
            <td style="background: #0d1b2a; padding: 30px; text-align: center;">
                <a href="#" style="background: linear-gradient(135deg, #00d2ff, #8a2be2); color: #ffffff; padding: 16px 40px; text-decoration: none; border-radius: 30px; font-weight: 600; display: inline-block;">Explore Now</a>
            </td>
        </tr>
        <tr>
            <td style="background: #0a0e27; padding: 30px; border-top: 1px solid rgba(255,255,255,0.1);">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
                    <tr>
                        <td style="text-align: center;">
                            <p style="color: rgba(255,255,255,0.5); margin: 0; font-size: 13px;">© 2026 TechBrand. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
    }

    private function getWarmOrangeTemplate($layout)
    {
        $columns = $layout === 'double' ? '
            <tr>
                <td style="padding: 30px; background: #fff5f5; border-radius: 15px; margin: 10px;">
                    <h3 style="color: #ff6b6b; margin: 0 0 15px 0;">⚡ Quick Action</h3>
                    <p style="color: #666; margin: 0; line-height: 1.6;">Take action now and get instant results!</p>
                </td>
                <td style="padding: 30px; background: #fff9e6; border-radius: 15px; margin: 10px;">
                    <h3 style="color: #feca57; margin: 0 0 15px 0;">🎁 Bonus Offer</h3>
                    <p style="color: #666; margin: 0; line-height: 1.6;">Get extra bonus with your purchase today!</p>
                </td>
            </tr>
        ' : '
            <tr>
                <td style="padding: 50px;">
                    <h2 style="color: #ff6b6b; margin: 0 0 20px 0; font-size: 32px; text-align: center;">🔥 Hot Deal Alert!</h2>
                    <p style="color: #666; margin: 0 0 20px 0; line-height: 1.8; text-align: center; font-size: 18px;">This is your last chance to grab this amazing offer!</p>
                    <div style="background: linear-gradient(135deg, #ff6b6b, #feca57); padding: 25px; border-radius: 15px; text-align: center; margin: 20px 0;">
                        <p style="color: #ffffff; margin: 0; font-size: 24px; font-weight: 700;">70% OFF</p>
                        <p style="color: rgba(255,255,255,0.9); margin: 10px 0 0 0;">Ends in 24 hours!</p>
                    </div>
                </td>
            </tr>
        ';

        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body style="margin: 0; padding: 0; font-family: Poppin, sans-serif; background: #fff5f5;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td style="background: linear-gradient(135deg, #ff6b6b, #feca57); padding: 50px 30px;">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 40px; font-weight: 800;">🔥 FLASH SALE</h1>
                            <p style="color: rgba(255,255,255,0.9); margin: 15px 0 0 0; font-size: 20px;">Up to 70% OFF - Limited Time!</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="background: #ffffff; padding: 0;">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
                    ' . $columns . '
                </table>
            </td>
        </tr>
        <tr>
            <td style="background: #ffffff; padding: 30px; text-align: center;">
                <a href="#" style="background: linear-gradient(135deg, #ff6b6b, #feca57); color: #ffffff; padding: 18px 50px; text-decoration: none; border-radius: 50px; font-weight: 700; font-size: 18px; display: inline-block;">Shop Now!</a>
            </td>
        </tr>
        <tr>
            <td style="background: #ff6b6b; padding: 30px;">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
                    <tr>
                        <td style="text-align: center;">
                            <p style="color: rgba(255,255,255,0.8); margin: 0; font-size: 14px;">ShopNow Inc. | 50% OFF everything this week only!</p>
                            <p style="color: rgba(255,255,255,0.6); margin: 10px 0 0 0; font-size: 12px;">© 2026 ShopNow. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
    }

    private function getGreenNatureTemplate($layout)
    {
        $columns = $layout === 'double' ? '
            <tr>
                <td style="padding: 30px;">
                    <div style="width: 100%; height: 120px; background: linear-gradient(135deg, #00ff88, #00d2ff); border-radius: 15px; margin-bottom: 20px;"></div>
                    <h3 style="color: #00b359; margin: 0 0 10px 0;">Eco Friendly</h3>
                    <p style="color: #666; margin: 0; line-height: 1.6;">Sustainable products for a better tomorrow.</p>
                </td>
                <td style="padding: 30px;">
                    <div style="width: 100%; height: 120px; background: linear-gradient(135deg, #00d2ff, #00b399); border-radius: 15px; margin-bottom: 20px;"></div>
                    <h3 style="color: #00b359; margin: 0 0 10px 0;">100% Organic</h3>
                    <p style="color: #666; margin: 0; line-height: 1.6;">Pure natural ingredients in every product.</p>
                </td>
            </tr>
        ' : '
            <tr>
                <td style="padding: 50px;">
                    <h2 style="color: #00b359; margin: 0 0 20px 0; font-size: 32px; text-align: center;">🌿 Live Naturally</h2>
                    <p style="color: #666; margin: 0 0 20px 0; line-height: 1.8; text-align: center; font-size: 16px;">Embrace a healthier lifestyle with our organic products. Carefully sourced, sustainably made.</p>
                    <p style="color: #666; margin: 0; line-height: 1.8; text-align: center;">Join the movement towards a greener, cleaner future for everyone.</p>
                </td>
            </tr>
        ';

        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body style="margin: 0; padding: 0; font-family: Poppins, sans-serif; background: #e8f5e9;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td style="background: linear-gradient(135deg, #00ff88, #00d2ff); padding: 40px;">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="text-align: center;">
                            <span style="font-size: 40px;">🌿</span>
                            <h1 style="color: #ffffff; margin: 15px 0 0 0; font-size: 32px; font-weight: 700;">GreenLife</h1>
                            <p style="color: rgba(255,255,255,0.9); margin: 10px 0 0 0; font-size: 16px;">Organic & Sustainable</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="background: #ffffff; padding: 0;">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
                    ' . $columns . '
                </table>
            </td>
        </tr>
        <tr>
            <td style="background: #ffffff; padding: 30px; text-align: center;">
                <a href="#" style="background: linear-gradient(135deg, #00ff88, #00d2ff); color: #ffffff; padding: 16px 40px; text-decoration: none; border-radius: 30px; font-weight: 600; display: inline-block;">Explore Products</a>
            </td>
        </tr>
        <tr>
            <td style="background: #00b359; padding: 30px;">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto;">
                    <tr>
                        <td style="text-align: center;">
                            <p style="color: rgba(255,255,255,0.8); margin: 0; font-size: 14px;">🌿 GreenLife Organics | Protecting the planet, one product at a time</p>
                            <p style="color: rgba(255,255,255,0.6); margin: 10px 0 0 0; font-size: 12px;">© 2026 GreenLife. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
    }

    public function store(Request $request)
    {
        $request->validate([
            'template_name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body' => 'required',
        ]);

        EmailTemplate::create($request->all());

        return back()->with('success', 'Email template created successfully!');
    }
}