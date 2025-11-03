<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Secret Santa Assignment</title>
    <style>
        /* Light mode (default) */
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333333 !important;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa !important;
        }
        .container {
            background-color: #ffffff !important;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border: 1px solid #e0e0e0;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e74c3c;
        }
        .header h1 {
            color: #27ae60 !important;
            margin: 0;
            font-size: 28px;
        }
        .header p {
            color: #333333 !important;
        }
        .assignment-box {
            background: linear-gradient(135deg, #e74c3c, #c0392b) !important;
            color: #ffffff !important;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            margin: 20px 0;
            border: 2px solid #e74c3c;
        }
        .assignment-box h2 {
            margin: 0 0 10px 0;
            font-size: 24px;
            color: #ffffff !important;
        }
        .assignment-box p {
            color: #ffffff !important;
        }
        .receiver-name {
            font-size: 32px;
            font-weight: bold;
            margin: 15px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            color: #ffffff !important;
        }
        .details {
            background-color: #f8f9fa !important;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border: 1px solid #e0e0e0;
        }
        .details h3 {
            color: #333333 !important;
        }
        .details p, .details li {
            color: #333333 !important;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dddddd;
            color: #666666 !important;
            font-size: 14px;
        }
        .emoji {
            font-size: 24px;
        }
        .highlight {
            color: #e74c3c !important;
            font-weight: bold;
        }
        .warning-box {
            background-color: #fff3cd !important;
            border: 1px solid #ffeaa7 !important;
            color: #856404 !important;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .warning-box p {
            color: #856404 !important;
        }
        .wishlist-note {
            font-size: 14px !important;
            color: #666666 !important;
        }
        .wishlist-price {
            color: #27ae60 !important;
            font-weight: bold;
        }
        .wishlist-link {
            color: #3498db !important;
            text-decoration: none;
        }
        
        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            body {
                background-color: #1a1a1a !important;
                color: #e0e0e0 !important;
            }
            .container {
                background-color: #2d2d2d !important;
                border: 1px solid #404040;
                box-shadow: 0 2px 10px rgba(255,255,255,0.1);
            }
            .header h1 {
                color: #4ade80 !important;
            }
            .header p {
                color: #e0e0e0 !important;
            }
            .details {
                background-color: #3a3a3a !important;
                border: 1px solid #505050;
            }
            .details h3 {
                color: #e0e0e0 !important;
            }
            .details p, .details li {
                color: #e0e0e0 !important;
            }
            .footer {
                border-top: 1px solid #505050;
                color: #b0b0b0 !important;
            }
            .warning-box {
                background-color: #3d3d1a !important;
                border: 1px solid #5a5a2a !important;
                color: #f0e68c !important;
            }
            .warning-box p {
                color: #f0e68c !important;
            }
            .wishlist-note {
                color: #b0b0b0 !important;
            }
            .wishlist-price {
                color: #4ade80 !important;
            }
            .wishlist-link {
                color: #60a5fa !important;
            }
        }
        
        /* Outlook dark mode support */
        [data-ogsc] body {
            background-color: #1a1a1a !important;
            color: #e0e0e0 !important;
        }
        [data-ogsc] .container {
            background-color: #2d2d2d !important;
            border: 1px solid #404040 !important;
        }
        [data-ogsc] .header h1 {
            color: #4ade80 !important;
        }
        [data-ogsc] .header p {
            color: #e0e0e0 !important;
        }
        [data-ogsc] .details {
            background-color: #3a3a3a !important;
            border: 1px solid #505050 !important;
        }
        [data-ogsc] .details h3,
        [data-ogsc] .details p,
        [data-ogsc] .details li {
            color: #e0e0e0 !important;
        }
        [data-ogsc] .footer {
            border-top: 1px solid #505050 !important;
            color: #b0b0b0 !important;
        }
        [data-ogsc] .warning-box {
            background-color: #3d3d1a !important;
            border: 1px solid #5a5a2a !important;
            color: #f0e68c !important;
        }
        [data-ogsc] .warning-box p {
            color: #f0e68c !important;
        }
        [data-ogsc] .wishlist-note {
            color: #b0b0b0 !important;
        }
        [data-ogsc] .wishlist-price {
            color: #4ade80 !important;
        }
        [data-ogsc] .wishlist-link {
            color: #60a5fa !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><span class="emoji">🎄</span> Secret Santa {{ $assignment->assignment_year }} <span class="emoji">🎁</span></h1>
            <p>Ho ho ho! Your Secret Santa assignment is here!</p>
        </div>

        <p>Dear <strong>{{ $giver->name }}</strong>,</p>

        <p>The moment you've been waiting for has arrived! You have been selected to be a Secret Santa, and we're excited to reveal who you'll be spreading holiday cheer to this year.</p>

        <div class="assignment-box">
            <h2><span class="emoji">🎯</span> Your Secret Santa Assignment</h2>
            <div class="receiver-name">{{ $receiver->name }}</div>
            <p>You are the Secret Santa for this wonderful person!</p>
        </div>

        <div class="details">
            <h3><span class="emoji">📋</span> Important Details:</h3>
            <ul>
                <li><strong>Assignment Year:</strong> {{ $assignment->assignment_year }}</li>
                <li><strong>Assigned On:</strong> {{ $assignment->assigned_at->format('F j, Y \a\t g:i A') }}</li>
                <li><strong>Spend cap:</strong> R200.00</li>
                <li><strong>Keep it Secret:</strong> Remember, this is a <span class="highlight">SECRET</span> Santa exchange!</li>
                <li><strong>Have Fun:</strong> Think about what would make {{ $receiver->name }} smile! <span class="emoji">😊</span></li>
            </ul>
        </div>

        @if($receiver->wishlists && $receiver->wishlists->count() > 0)
        <div class="details">
            <h3><span class="emoji">🎁</span> {{ $receiver->name }}'s Wishlist:</h3>
            <p>Great news! {{ $receiver->name }} has shared some gift ideas to help inspire you:</p>
            <ul style="margin: 15px 0;">
                @foreach($receiver->wishlists as $wishlistItem)
                <li style="margin-bottom: 10px;">
                    <strong>{{ $wishlistItem->item }}</strong>
                    @if($wishlistItem->description)
                        <br><em class="wishlist-note">{{ $wishlistItem->description }}</em>
                    @endif
                    @if($wishlistItem->price)
                        <br><span class="wishlist-price">Approx. R{{ number_format($wishlistItem->price, 2) }}</span>
                    @endif
                    @if($wishlistItem->url)
                        <br><a href="{{ $wishlistItem->url }}" class="wishlist-link">🔗 View Product</a>
                    @endif
                </li>
                @endforeach
            </ul>
            <p class="wishlist-note"><em>These are just suggestions - feel free to get creative with your gift choice!</em></p>
        </div>
        @endif

        <div class="warning-box">
            <p><strong><span class="emoji">🤫</span> Remember:</strong> The magic of Secret Santa is in the surprise! Don't reveal that you're {{ $receiver->name }}'s Secret Santa until the big reveal.</p>
        </div>

        <p>We hope you have a wonderful time planning something special for {{ $receiver->name }}. The joy of giving is what makes the holiday season so magical!</p>

        <p>Happy Holidays and enjoy being someone's Secret Santa!</p>

        <div class="footer">
            <p><span class="emoji">🎅</span> <em>Sent with holiday cheer from the Secret Santa Assignment System</em> <span class="emoji">🤶</span></p>
            <p><small>This email was automatically generated on {{ now()->format('F j, Y \a\t g:i A') }}</small></p>
        </div>
    </div>
</body>
</html>
