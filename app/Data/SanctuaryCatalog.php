<?php

namespace App\Data;

class SanctuaryCatalog
{
    public static function services(): array
    {
        return [
            [
                'id' => 'srv-private-yoga',
                'slug' => '1-on-1-private-yoga-session',
                'title' => '1:1 Private Yoga Session',
                'category' => 'Private Session',
                'badge' => '60 Mins • Personalized',
                'price' => 95,
                'duration' => '60 Minutes',
                'format' => 'Global Online / New Delhi / Dubai',
                'img' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=900&q=85',
                'short_desc' => 'Tailored alignment, therapeutic mobility, breathwork, and strength sequencing built exclusively around your body.',
                'full_desc' => 'Experience a deeply personalized one-on-one yoga session designed around your unique posture, energy, and wellness goals. Whether you are recovering from stiffness, building core strength, or deepening your Asana practice, every cue and modification is crafted just for you.',
                'highlights' => [
                    'Full posture, mobility & breath assessment',
                    'Custom Hatha, Vinyasa, or Yin sequence for your body',
                    'Take-home 10-minute daily movement blueprint',
                    'Available live on Zoom worldwide or in-studio in New Delhi & Dubai',
                ],
                'is_donation' => false,
            ],
            [
                'id' => 'srv-private-healing',
                'slug' => '1-on-1-private-healing-session',
                'title' => '1:1 Private Healing Session',
                'category' => 'Energy & Healing',
                'badge' => '60 Mins • Deep Restoration',
                'price' => 110,
                'duration' => '60 Minutes',
                'format' => 'Distance Healing / In-Studio',
                'img' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=900&q=85',
                'short_desc' => 'Intuitive energy clearing, Reiki & Theta-informed emotional release to restore inner harmony and calm.',
                'full_desc' => 'A sacred restorative container combining gentle Reiki energy alignment, nervous system down-regulation, and intuitive somatic release. Designed to dissolve energetic stagnation, ease emotional heaviness, and reconnect you with deep peace.',
                'highlights' => [
                    'Gentle chakra balancing & energetic clearing',
                    'Nervous system grounding & guided relaxation',
                    'Post-session integration notes & ritual recommendations',
                    'Available globally online or in-person in New Delhi & Dubai',
                ],
                'is_donation' => false,
            ],
            [
                'id' => 'srv-private-coaching',
                'slug' => '1-on-1-private-coaching',
                'title' => '1:1 Private Coaching',
                'category' => 'Holistic Coaching',
                'badge' => '75 Mins • Lifestyle & Mindset',
                'price' => 140,
                'duration' => '75 Minutes',
                'format' => 'Global Online / Studio Consultation',
                'img' => 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?auto=format&fit=crop&w=900&q=85',
                'short_desc' => 'Mindful lifestyle architecture, Ayurveda-aligned habits, breath tools, and sustained personal transformation.',
                'full_desc' => 'Step into clarity and sustainable balance with dedicated 1:1 holistic coaching. Together we bridge movement, mindfulness, Ayurvedic daily rhythms, and emotional resilience so your wellbeing supports every area of your life and work.',
                'highlights' => [
                    'Personalized holistic lifestyle & stress-resilience roadmap',
                    'Ayurveda-aligned daily routine (Dinacharya) & breath practices',
                    '7-day WhatsApp accountability check-in following your session',
                    'Ideal for founders, leaders & seekers ready for grounded change',
                ],
                'is_donation' => false,
            ],
            [
                'id' => 'srv-somatic-breathwork',
                'slug' => 'transformational-somatic-breathwork',
                'title' => 'Transformational Somatic BreathWork',
                'category' => 'Breathwork',
                'badge' => '75 Mins • Somatic Release',
                'price' => 65,
                'duration' => '75 Minutes',
                'format' => 'Live Online & Studio Immersion',
                'img' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=85',
                'short_desc' => 'Conscious connected breathing and somatic release to unlock stored tension and reset your nervous system.',
                'full_desc' => 'A guided somatic breathwork journey that bypasses overthinking and works directly with the body’s wisdom. Using rhythmic conscious breath, sound, and gentle somatic cues, you release stored stress and awaken clarity, vitality, and emotional lightness.',
                'highlights' => [
                    'Safe, trauma-informed somatic breathwork pacing',
                    'Curated acoustic soundscape & nervous system integration',
                    'Pre-session preparation guide & aftercare audio',
                    'Open to beginners and experienced practitioners worldwide',
                ],
                'is_donation' => false,
            ],
            [
                'id' => 'srv-reiki-courses',
                'slug' => 'reiki-courses',
                'title' => 'Reiki Courses',
                'category' => 'Certification Course',
                'badge' => 'Level I & II • Attunement',
                'price' => 199,
                'duration' => '2-Day Training + Manual',
                'format' => 'Global Online Live / Studio',
                'img' => 'https://images.unsplash.com/photo-1575052814086-f385e2e2ad1b?auto=format&fit=crop&w=900&q=85',
                'short_desc' => 'Learn traditional Usui Reiki healing for self-care, family, and holistic practitioner certification.',
                'full_desc' => 'Awaken your innate capacity to channel healing energy. Our comprehensive Reiki training covers energetic anatomy, traditional hand positions, sacred symbols, distance healing techniques, and ethical practice—complete with attunements and certification.',
                'highlights' => [
                    'Official Reiki Level I & II attunements & practitioner certificate',
                    'Illustrated digital training manual & guided self-healing audios',
                    'Hands-on practice for in-person & distance sessions',
                    'Lifetime access to monthly practitioner practice circles',
                ],
                'is_donation' => false,
            ],
            [
                'id' => 'srv-theta-healing',
                'slug' => 'thetahealing-courses',
                'title' => 'ThetaHealing® Courses',
                'category' => 'Certification Course',
                'badge' => 'Practitioner Immersion',
                'price' => 249,
                'duration' => '3-Day Live Immersion',
                'format' => 'Live Interactive Online / Studio',
                'img' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=85',
                'short_desc' => 'Discover Theta brainwave meditation to shift limiting subconscious beliefs and cultivate intuitive clarity.',
                'full_desc' => 'An immersive certification pathway into ThetaHealing® meditation and subconscious belief work. Learn how to access the deeply relaxed Theta state, identify limiting patterns, and replace them with empowering states of peace, abundance, and health.',
                'highlights' => [
                    'Guided Theta state meditation & intuitive scanning practice',
                    'Core belief-work techniques & partner practice sessions',
                    'Comprehensive digital workbook & certification upon completion',
                    'Small cohort size for personal teacher mentorship',
                ],
                'is_donation' => false,
            ],
            [
                'id' => 'srv-retreats',
                'slug' => 'wellness-retreats',
                'title' => 'Retreats — JT8TI Sanctuary',
                'category' => 'Luxury Retreats',
                'badge' => 'India & UAE • Multi-Day',
                'price' => 490,
                'duration' => '3 to 5 Days',
                'format' => 'New Delhi / Himalayas / Dubai Desert',
                'img' => 'https://images.unsplash.com/photo-1552196563-55cd4e45efb3?auto=format&fit=crop&w=900&q=85',
                'short_desc' => 'Curated sanctuary retreats uniting sunrise yoga, somatic breathwork, sound healing, and nourishing Ayurvedic cuisine.',
                'full_desc' => 'Step away from daily noise and immerse yourself in stillness, movement, and soulful community. Our seasonal retreats across serene Indian sanctuaries and tranquil UAE desert lofts offer transformative workshops, healing circles, and restorative nature time.',
                'highlights' => [
                    'Twice-daily Yoga, Mobility & Somatic Breathwork sessions',
                    'Evening Candlelight Yin, Reiki circles & Sound Baths',
                    'Seasonal Ayurvedic meals, herbal infusions & wellness workshops',
                    'Flexible retreat deposit option to reserve your suite',
                ],
                'is_donation' => false,
            ],
            [
                'id' => 'srv-donate',
                'slug' => 'donate-support-sanctuary',
                'title' => 'Donate & Conscious Contribution',
                'category' => 'Community Support',
                'badge' => 'Pay It Forward',
                'price' => 25,
                'duration' => 'One-Time Contribution',
                'format' => 'Global Community Fund',
                'img' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=85',
                'short_desc' => 'Support complimentary community yoga, youth mindfulness scholarships, and healing sessions for those in need.',
                'full_desc' => 'Your generous contribution directly funds sponsored yoga mats, free community breathwork circles, and teen mindfulness sessions for individuals who otherwise could not access holistic care. Every contribution makes mindful wellbeing accessible.',
                'highlights' => [
                    '100% supports sponsored community & youth wellness sessions',
                    'Choose from $25, $50, $100, or $250 contribution tiers',
                    'Receive an instant thank-you & community impact note',
                    'Supports outreach across Global Online, New Delhi & Dubai',
                ],
                'is_donation' => true,
            ],
        ];
    }

    public static function findServiceBySlug(string $slug): ?array
    {
        foreach (self::services() as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }

    public static function heroSlides(): array
    {
        return [
            [
                'badge' => 'Holistic Yoga & Strength',
                'title' => 'Awaken Your Body in Morning Light',
                'subtitle' => 'Daily Hatha, Vinyasa Flow & core-strengthening sequences crafted for every level.',
                'img' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1600&q=90',
                'alt' => 'Woman practicing sunlit holistic yoga pose',
            ],
            [
                'badge' => 'Dynamic Fitness & Mobility',
                'title' => 'Build Lean Power Without Burnout',
                'subtitle' => 'Intelligent 10-minute mobility drills and sculpted functional strength for pain-free movement.',
                'img' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=90',
                'alt' => 'Dynamic fitness and mindful movement studio session',
            ],
            [
                'badge' => 'Studio & Live Sanctuary',
                'title' => 'Balance, Flexibility & Flow Together',
                'subtitle' => 'Practice at our studios in New Delhi & Dubai, or join Global Online Yoga & Wellness Sessions from home.',
                'img' => 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?auto=format&fit=crop&w=1600&q=90',
                'alt' => 'Balanced yoga stretch on mat in studio',
            ],
            [
                'badge' => 'Breathwork & Deep Recovery',
                'title' => 'Reset Your Nervous System Daily',
                'subtitle' => 'Guided Pranayama, restorative Yin, and crystal sound baths for deep restful sleep.',
                'img' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1600&q=90',
                'alt' => 'Peaceful outdoor meditation and mindful breathing',
            ],
        ];
    }

    public static function offerings(): array
    {
        return [
            [
                'title' => 'Public Studio & Live',
                'badge' => 'Studio & Live',
                'badge_class' => 'bg-alabaster/95 text-forest',
                'img' => 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?auto=format&fit=crop&w=700&q=80',
                'description' => 'Daily Vinyasa, Hatha, Yin & Sound Baths in our sunlit sanctuary or streamed live with real-time alignment cues.',
                'type' => 'link',
                'href' => '#schedule',
                'cta' => 'View Class Schedule →',
            ],
            [
                'title' => 'Private 1-on-1 Coaching',
                'badge' => 'Bespoke 1:1',
                'badge_class' => 'bg-terracotta text-white',
                'img' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=700&q=80',
                'description' => 'Tailored therapeutic yoga, injury rehabilitation, Reiki energy balancing, and a custom 10-minute home blueprint.',
                'type' => 'modal',
                'modal_title' => 'Private 1-on-1 Holistic Coaching',
                'modal_subtitle' => '60 Mins • In-Studio or Zoom',
                'cta' => 'Book Private Session →',
            ],
            [
                'title' => 'Corporate Wellness',
                'badge' => 'Teams & Retreats',
                'badge_class' => 'bg-alabaster/95 text-forest',
                'img' => 'https://images.unsplash.com/photo-1575052814086-f385e2e2ad1b?auto=format&fit=crop&w=700&q=80',
                'description' => 'Desk-decompression movement, breathwork for nervous system resilience, and executive mindfulness workshops.',
                'type' => 'modal',
                'modal_title' => 'Corporate Wellness Program',
                'modal_subtitle' => 'On-Site or Virtual Team Workshop',
                'cta' => 'Request Team Proposal →',
            ],
            [
                'title' => 'Teen & Youth Yoga',
                'badge' => 'Ages 12–19',
                'badge_class' => 'bg-alabaster/95 text-forest',
                'img' => 'https://images.unsplash.com/photo-1552196563-55cd4e45efb3?auto=format&fit=crop&w=700&q=80',
                'description' => 'Empowering young minds with joyful movement, exam-stress breath tools, posture confidence, and inner calm.',
                'type' => 'modal',
                'modal_title' => 'Teen & Youth Mindfulness Series',
                'modal_subtitle' => 'Weekly Small-Group Sessions',
                'cta' => 'Enroll Youth Series →',
            ],
        ];
    }

    public static function scheduleClasses(): array
    {
        return [
            ['id' => 'c1', 'day' => 'Mon', 'time' => '07:30 AM', 'title' => 'Solar Vinyasa Awakening', 'instructor' => 'Johanna G.', 'style' => 'Vinyasa', 'level' => 'All Levels', 'spots' => 4, 'room' => 'Sunlit Loft'],
            ['id' => 'c2', 'day' => 'Mon', 'time' => '06:30 PM', 'title' => 'Candlelight Yin & Crystal Bowls', 'instructor' => 'Ania K.', 'style' => 'Yin & Sound', 'level' => 'Restorative', 'spots' => 3, 'room' => 'Lotus Sanctuary'],
            ['id' => 'c3', 'day' => 'Tue', 'time' => '09:00 AM', 'title' => 'Spine & Hip Mobility Flow', 'instructor' => 'Ania K.', 'style' => 'Vinyasa', 'level' => 'Beginner Friendly', 'spots' => 6, 'room' => 'Sunlit Loft'],
            ['id' => 'c4', 'day' => 'Wed', 'time' => '07:00 AM', 'title' => 'Kundalini Breath & Kriya', 'instructor' => 'Maya R.', 'style' => 'Kundalini', 'level' => 'All Levels', 'spots' => 5, 'room' => 'Lotus Sanctuary'],
            ['id' => 'c5', 'day' => 'Thu', 'time' => '05:30 PM', 'title' => 'Nervous System Breathwork Reset', 'instructor' => 'Johanna G.', 'style' => 'Breathwork', 'level' => 'All Levels', 'spots' => 7, 'room' => 'Live + Studio'],
            ['id' => 'c6', 'day' => 'Fri', 'time' => '08:30 AM', 'title' => 'Prana Flow & Core Intelligence', 'instructor' => 'Ania K.', 'style' => 'Vinyasa', 'level' => 'Intermediate', 'spots' => 2, 'room' => 'Sunlit Loft'],
            ['id' => 'c7', 'day' => 'Sat', 'time' => '10:00 AM', 'title' => 'Sacred Sound Bath & Yoga Nidra', 'instructor' => 'Johanna & Maya', 'style' => 'Yin & Sound', 'level' => 'All Levels', 'spots' => 3, 'room' => 'Lotus Sanctuary'],
            ['id' => 'c8', 'day' => 'Sat', 'time' => '04:00 PM', 'title' => 'Pranayama & Meditation Immersion', 'instructor' => 'Johanna G.', 'style' => 'Breathwork', 'level' => 'All Levels', 'spots' => 8, 'room' => 'Live + Studio'],
        ];
    }

    public static function storeProducts(): array
    {
        return [
            [
                'id' => 'prod-1',
                'category' => 'Courses',
                'title' => 'Strong Without Pain in 10 Mins/Day',
                'price' => 59,
                'badge' => '24 Video Lessons',
                'desc' => 'A 4-week progressive mobility and joint-strength system designed for real bodies over 35+.',
                'img' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=700&q=80',
            ],
            [
                'id' => 'prod-2',
                'category' => 'Courses',
                'title' => 'Neck, Shoulder & Upper Back Release',
                'price' => 49,
                'badge' => '14 Guided Sessions',
                'desc' => 'Undo years of desk posture, tension headaches, and shallow breathing with gentle myofascial release.',
                'img' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=700&q=80',
            ],
            [
                'id' => 'prod-3',
                'category' => 'E-Books',
                'title' => 'Ayurvedic Kitchen & Seasonal Rituals',
                'price' => 29,
                'badge' => '110-Page Illustrated PDF',
                'desc' => '60+ tridoshic recipes, herbal tonics, and daily Dinacharya routines to balance digestion and energy.',
                'img' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=700&q=80',
            ],
            [
                'id' => 'prod-4',
                'category' => 'E-Books',
                'title' => 'Joint Health & Fascia Hydration Guide',
                'price' => 24,
                'badge' => 'Interactive Workbook',
                'desc' => 'Keep your hips, knees, and spine nourished naturally with daily 5-minute lubrication rituals.',
                'img' => 'https://images.unsplash.com/photo-1575052814086-f385e2e2ad1b?auto=format&fit=crop&w=700&q=80',
            ],
            [
                'id' => 'prod-5',
                'category' => 'Bundles',
                'title' => 'Complete Home Sanctuary Bundle',
                'price' => 119,
                'badge' => 'Best Value • Save $42',
                'desc' => 'Includes all 3 signature movement courses plus both illustrated Ayurveda & Joint Health e-books.',
                'img' => 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?auto=format&fit=crop&w=700&q=80',
            ],
            [
                'id' => 'prod-6',
                'category' => 'Bundles',
                'title' => 'Sleep & Nervous System Deep Reset',
                'price' => 69,
                'badge' => 'Course + 7 Nidra Audios',
                'desc' => 'Evening Yin sequences paired with 7 studio-recorded Yoga Nidra soundscapes for restorative sleep.',
                'img' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=700&q=80',
            ],
        ];
    }

    public static function videoLibrary(): array
    {
        return [
            'Morning Mobility' => [
                ['title' => 'Bedside Spine & Ribcage Awakening', 'duration' => '12 mins', 'level' => 'All Levels', 'img' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=700&q=80'],
                ['title' => 'Happy Hips & Hamstring Decompression', 'duration' => '18 mins', 'level' => 'Beginner', 'img' => 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?auto=format&fit=crop&w=700&q=80'],
                ['title' => 'Lymphatic Tapping & Sun Breath', 'duration' => '10 mins', 'level' => 'All Levels', 'img' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=700&q=80'],
            ],
            'Pain-Free Spine' => [
                ['title' => 'Lower Back Relief & Psoas Release', 'duration' => '22 mins', 'level' => 'Therapeutic', 'img' => 'https://images.unsplash.com/photo-1575052814086-f385e2e2ad1b?auto=format&fit=crop&w=700&q=80'],
                ['title' => 'Posture Reset for Desk Workers', 'duration' => '15 mins', 'level' => 'All Levels', 'img' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=700&q=80'],
                ['title' => 'Deep Core Stability Without Crunches', 'duration' => '20 mins', 'level' => 'Intermediate', 'img' => 'https://images.unsplash.com/photo-1552196563-55cd4e45efb3?auto=format&fit=crop&w=700&q=80'],
            ],
            'Evening Yin' => [
                ['title' => 'Supported Heart Opener & Restorative Yin', 'duration' => '30 mins', 'level' => 'Restorative', 'img' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=700&q=80'],
                ['title' => 'Legs Up The Wall & Vagus Nerve Calm', 'duration' => '15 mins', 'level' => 'All Levels', 'img' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=700&q=80'],
                ['title' => 'Crystal Bowl Sound Bath & Breath', 'duration' => '25 mins', 'level' => 'All Levels', 'img' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=700&q=80'],
            ],
        ];
    }

    public static function journalArticles(): array
    {
        return [
            [
                'id' => 'j1',
                'category' => 'Recipes',
                'readTime' => '4 min read',
                'title' => 'Golden Ashwagandha & Cardamom Moon Milk',
                'excerpt' => 'A warming Ayurvedic bedtime elixir that calms Vata restlessness and invites deep, uninterrupted sleep.',
                'img' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=700&q=80',
                'content' => 'Warm 1 cup of organic almond or oat milk gently over low heat with 1/2 tsp turmeric, 1/4 tsp ashwagandha root powder, two crushed green cardamom pods, and a pinch of black pepper. Whisk until frothy, remove from heat, and stir in 1 tsp raw honey once slightly cooled. Sip 30 minutes before sleep.',
            ],
            [
                'id' => 'j2',
                'category' => 'Reflections',
                'readTime' => '5 min read',
                'title' => 'Why Softness Is the Highest Form of Strength',
                'excerpt' => 'When we stop forcing our bodies into rigid shapes, true stability and emotional resilience naturally emerge.',
                'img' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=700&q=80',
                'content' => 'In modern fitness culture, we are taught to push past tension. Yet in classical yoga philosophy (Sthira Sukham Asanam), every posture is a dialogue between steadiness and ease. When you soften your jaw and lengthen your exhale, your fascia hydrates and your nervous system shifts from defense into repair.',
            ],
            [
                'id' => 'j3',
                'category' => 'Tips',
                'readTime' => '3 min read',
                'title' => '3 Micro-Movements to Undo 8 Hours of Sitting',
                'excerpt' => 'Simple 90-second spinal waves and hip openers you can practice right beside your desk between meetings.',
                'img' => 'https://images.unsplash.com/photo-1575052814086-f385e2e2ad1b?auto=format&fit=crop&w=700&q=80',
                'content' => '1. Seated Cat-Cow with Ribcage Circles (45 seconds) to rehydrate thoracic discs. 2. Standing Figure-Four Hip Hinge (30 seconds per side) to release deep piriformis tension. 3. Extended Exhale Breath (4 seconds in, 7 seconds out) to drop cortisol immediately.',
            ],
        ];
    }

    public static function testimonials(): array
    {
        return [
            ['name' => 'Elena M.', 'role' => 'Inner Circle Member • London', 'text' => '“I used to wake up with stiff hips every morning. Ania’s 10-minute routine gave me back effortless mobility without ever feeling intimidated.”'],
            ['name' => 'Tariq A.', 'role' => 'Studio Practitioner • Dubai, UAE', 'text' => '“JT8TI feels like stepping into another world. The candlelight Yin & sound bath on Mondays completely resets my week.”'],
            ['name' => 'Sophia R.', 'role' => '1-on-1 Coaching Client • Munich', 'text' => '“Johanna’s therapeutic guidance helped me rebuild strength safely after a lower-back injury. Warm, deeply knowledgeable, and zero ego.”'],
            ['name' => 'Claire D.', 'role' => 'Corporate Wellness Lead', 'text' => '“Our team’s stress levels visibly dropped after our 6-week breathwork and desk-mobility series. Truly transformative.”'],
        ];
    }

    public static function faqs(): array
    {
        return [
            ['q' => 'I am a complete beginner and not flexible—can I join?', 'a' => 'Absolutely. Flexibility is never a prerequisite for yoga—it is a natural byproduct. Every studio and online class includes clear modifications, props, and supportive pacing.'],
            ['q' => 'How does the 7-Day Free Trial work?', 'a' => 'You get immediate access to our Basic Sanctuary library, weekly meditations, and community for 7 days at $0. You can cancel in one click anytime before the trial ends.'],
            ['q' => 'What is the difference between Online Courses and Membership?', 'a' => 'Individual courses and e-books are one-time purchases with lifetime access. The Inner Circle Membership unlocks all courses, e-books, the 250+ video library, and monthly live Q&A sessions.'],
            ['q' => 'Do I need to bring my own mat to the physical studio?', 'a' => 'No—our studios in New Delhi and Dubai provide complimentary Manduka mats, organic cotton bolsters, blocks, and post-class Ayurvedic herbal infusions.'],
        ];
    }

    public static function frontendPayload(): array
    {
        return [
            'services' => self::services(),
            'scheduleClasses' => self::scheduleClasses(),
            'storeProducts' => self::storeProducts(),
            'videoLibrary' => self::videoLibrary(),
            'journalArticles' => self::journalArticles(),
            'testimonials' => self::testimonials(),
            'faqs' => self::faqs(),
        ];
    }
}
