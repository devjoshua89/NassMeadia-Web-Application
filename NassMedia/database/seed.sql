USE nassmedia;

-- ──────────────────────────────────────────────
--  DEFAULT SUPER ADMIN
--  Password: Admin@2025
-- ──────────────────────────────────────────────
INSERT IGNORE INTO admins (name, email, password_hash, role) VALUES
('Nasiru Saidu', 'admin@nassmedia.com', '$2y$10$v8UFYWZQvCJnFRl.GhYvhuA8gp/oJr6oCBrQ.LyORkJlvX.lbpqeW', 'super_admin');

-- ──────────────────────────────────────────────
--  SERVICES
-- ──────────────────────────────────────────────
INSERT IGNORE INTO services (title, slug, short_desc, description, icon, order_num) VALUES
('Documentary Filmmaking', 'documentary-filmmaking', 'Compelling stories told through the lens of truth.', 'We produce powerful documentary films that capture real-world stories with cinematic excellence. From concept to delivery, our team handles research, filming, and post-production to create films that inform, inspire, and endure.', 'film', 1),
('Media Production', 'media-production', 'End-to-end media production for every platform.', 'Our full-service media production covers TV commercials, corporate videos, event coverage, and branded content. We bring professional-grade equipment and creative storytelling to every project.', 'video', 2),
('Photography', 'photography', 'Stunning imagery that tells your story.', 'From editorial and commercial to event and portrait photography, we capture moments with artistic precision. Our photography services are tailored to meet every creative and commercial need.', 'camera', 3),
('Drone Coverage', 'drone-coverage', 'Breathtaking aerial perspectives.', 'Our licensed drone pilots provide stunning aerial footage for events, real estate, documentaries, and more. We operate advanced UAV equipment to deliver cinematic sky views safely and legally.', 'wind', 4),
('Livestreaming', 'livestreaming', 'Professional live broadcast for any event.', 'Take your events to a global audience with our professional multi-camera livestreaming services. We handle setup, encoding, and broadcast to platforms like YouTube, Facebook, and more.', 'wifi', 5),
('Filmmaking', 'filmmaking', 'Feature films and short films with cinematic vision.', 'We craft short films, music videos, and feature productions with a strong narrative focus. Our experienced crew handles every stage of the filmmaking process with passion and precision.', 'play-circle', 6),
('Media Consultancy', 'media-consultancy', 'Strategic guidance for your media goals.', 'Benefit from years of media industry experience. We offer strategic consulting on content planning, media strategy, production workflows, and digital distribution for organizations and individuals.', 'briefcase', 7),
('Media Training', 'media-training', 'Build your skills with industry professionals.', 'Our hands-on media training programs are designed for aspiring journalists, filmmakers, photographers, and broadcasters. Learn from active professionals in real-world settings.', 'book-open', 8);

-- ──────────────────────────────────────────────
--  PORTFOLIO PROJECTS
-- ──────────────────────────────────────────────
INSERT IGNORE INTO portfolio_projects (title, slug, category, description, client, year, featured, order_num) VALUES
('Echoes of the Sahel', 'echoes-of-the-sahel', 'documentary', 'A cinematic documentary exploring the lives and resilience of communities across the Sahel region. Shot across three countries over six months.', 'NMW Productions', 2024, 1, 1),
('Lagos in Motion', 'lagos-in-motion', 'photography', 'A stunning photo essay capturing the energy, color, and humanity of everyday life in Lagos, Nigeria.', 'Self-initiated', 2024, 1, 2),
('Above the City', 'above-the-city', 'drone', 'Aerial coverage of Abuja from 400ft — a breathtaking perspective of Nigeria\'s capital city.', 'FCT Authority', 2023, 1, 3),
('The Last Season', 'the-last-season', 'films', 'Award-winning short film exploring themes of identity and change in modern Northern Nigeria.', 'NMW Studios', 2023, 1, 4),
('Arewa Cultural Festival', 'arewa-cultural-festival', 'events', 'Full event coverage of the annual Arewa Cultural Festival 2023, including photography and video.', 'Kano State Government', 2023, 0, 5),
('Desert Bloom', 'desert-bloom', 'documentary', 'A documentary following environmental activists working to restore degraded lands in the North of Nigeria.', 'GreenAfrica NGO', 2022, 1, 6);

-- ──────────────────────────────────────────────
--  TRAININGS
-- ──────────────────────────────────────────────
INSERT IGNORE INTO trainings (title, slug, description, duration, fee, visible) VALUES
('Camera Operation & Cinematography', 'camera-operation', 'Master the fundamentals of camera operation, composition, lighting, and cinematography for professional video production. Hands-on with DSLR and cinema cameras.', '4 Weeks', '₦45,000', 1),
('Video Editing & Post Production', 'video-editing', 'Learn industry-standard editing workflows using DaVinci Resolve and Adobe Premiere Pro. Covers color grading, audio mixing, and export workflows.', '6 Weeks', '₦55,000', 1),
('TV Presentation & Broadcast Journalism', 'tv-presentation', 'Training for aspiring TV anchors, reporters, and broadcast journalists. Covers presenting, voice, diction, field reporting, and news writing.', '4 Weeks', '₦40,000', 1),
('Script Writing & Storytelling', 'script-writing', 'Develop your storytelling voice and learn the craft of professional script writing for documentary, film, and broadcast media.', '3 Weeks', '₦35,000', 1),
('Drone Piloting & Aerial Cinematography', 'drone-piloting', 'Learn to safely operate drones for professional aerial footage. Covers flight regulations, cinematography techniques, and post-processing.', '2 Weeks', '₦50,000', 1),
('Social Media Content Creation', 'social-media-content', 'Create compelling visual content for social media platforms. Covers mobile videography, short-form storytelling, and brand content strategy.', '3 Weeks', '₦30,000', 1);

-- ──────────────────────────────────────────────
--  BLOG CATEGORIES & TAGS
-- ──────────────────────────────────────────────
INSERT IGNORE INTO blog_categories (name, slug) VALUES
('Industry News', 'industry-news'),
('Behind the Scenes', 'behind-the-scenes'),
('Tips & Tutorials', 'tips-tutorials'),
('Company Updates', 'company-updates'),
('Documentary', 'documentary');

INSERT IGNORE INTO blog_tags (name, slug) VALUES
('Filmmaking', 'filmmaking'),
('Photography', 'photography'),
('Nigeria', 'nigeria'),
('Equipment', 'equipment'),
('Tutorial', 'tutorial'),
('Drone', 'drone'),
('Storytelling', 'storytelling');

-- ──────────────────────────────────────────────
--  BLOG POSTS (DEMO)
-- ──────────────────────────────────────────────
INSERT IGNORE INTO blog_posts (title, slug, content, excerpt, status, author_id, category_id) VALUES
('The Art of Cinematic Storytelling in Documentary Film', 'art-of-cinematic-storytelling', '<p>Documentary filmmaking has evolved dramatically over the past decade. No longer confined to talking heads and narration, the modern documentary embraces cinematic techniques that once belonged exclusively to narrative fiction films.</p><p>At Nass Media World, we believe every true story deserves to be told beautifully. Our approach combines journalistic integrity with artistic vision — the result is work that moves audiences, challenges perspectives, and endures.</p><h2>The Power of the Visual Language</h2><p>Cinema is a visual medium first. Before a word is spoken, the audience reads meaning from light, color, composition, and movement. We spend as much time designing our visual language as we do conducting research interviews.</p><p>Whether shooting across the Sahel or in the heart of Lagos, we think carefully about what each frame communicates beyond the obvious — the texture of soil, the quality of early morning light, the geometry of a market stall.</p>', 'Modern documentary filmmaking embraces cinematic techniques. Here is how we approach visual storytelling at Nass Media World.', 'published', 1, 5),
('5 Essential Camera Settings Every Videographer Should Master', '5-essential-camera-settings', '<p>Understanding your camera settings is the foundation of professional video production. Whether you are shooting with a DSLR, mirrorless, or cinema camera, these five settings will make the biggest difference in your footage quality.</p><h2>1. Shutter Speed — The 180° Rule</h2><p>Your shutter speed should always be set to approximately double your frame rate. Shooting at 25fps? Use 1/50 shutter. This creates the natural motion blur our eyes are accustomed to from cinema.</p><h2>2. ISO — Keep It Low</h2><p>ISO controls your camera sensor sensitivity to light. Higher ISO means more noise. Always start at your camera base ISO and only push higher when lighting demands it.</p><h2>3. Aperture — Control Your Depth of Field</h2><p>A wide aperture (low f-number like f/1.8) creates beautiful background separation. A narrow aperture (high f-number like f/11) keeps everything in focus. Neither is wrong — both serve different creative purposes.</p>', 'Master these 5 camera settings to immediately improve the quality and professionalism of your video productions.', 'published', 1, 3),
('Behind the Scenes: Shooting "Echoes of the Sahel"', 'behind-scenes-echoes-sahel', '<p>Producing "Echoes of the Sahel" was one of the most challenging and rewarding projects in our history. Over six months, our crew traveled across Niger, Burkina Faso, and northern Nigeria to document the lives of communities living with climate change, conflict, and resilience.</p><p>In this behind-the-scenes piece, we share some of the challenges we faced and the lessons we learned along the way.</p><h2>Planning in Uncertainty</h2><p>Filming in the Sahel region required extensive logistical planning. Security conditions change rapidly. Weather is extreme. We had to build flexible shooting schedules that could adapt day by day.</p><p>Our research phase took three months — establishing community trust, working with local fixers and translators, and identifying the stories that most powerfully represented the region.</p>', 'Go behind the scenes of our award-nominated documentary and discover the challenges and discoveries of filming across the Sahel region.', 'published', 1, 5);

-- ──────────────────────────────────────────────
--  SETTINGS (SITE DEFAULTS)
-- ──────────────────────────────────────────────
INSERT IGNORE INTO settings (`key`, `value`) VALUES
('site_name', 'Nass Media World'),
('site_tagline', 'Cinematic Storytelling. Visual Excellence.'),
('site_email', 'hello@nassmedia.com'),
('site_phone', '+234 800 000 0000'),
('site_whatsapp', '+2348000000000'),
('site_address', 'Kaduna, Nigeria'),
('about_story', 'Nass Media World is a premier media production and storytelling company based in Nigeria. Founded by Nasiru Saidu, we have spent years building a reputation for cinematic excellence, honest documentary filmmaking, and innovative media solutions.'),
('about_mission', 'To tell authentic African stories with world-class cinematic quality that educates, inspires, and endures.'),
('about_vision', 'To be the leading media production house for African narratives across documentary, film, photography, and digital media.'),
('founder_name', 'Nasiru Saidu'),
('founder_title', 'Founder & Creative Director'),
('founder_bio', 'Nasiru Saidu is an award-winning filmmaker, photographer, and media entrepreneur. With over a decade of experience in documentary filmmaking, broadcast journalism, and media training, he founded Nass Media World to create a platform for authentic African storytelling.'),
('social_facebook', 'https://facebook.com/nassmediaworld'),
('social_twitter', 'https://twitter.com/nassmediaworld'),
('social_instagram', 'https://instagram.com/nassmediaworld'),
('social_youtube', 'https://youtube.com/nassmediaworld'),
('hero_headline', 'Cinematic Stories. Authentic Voices.'),
('hero_subheadline', 'Documentary Filmmaking · Photography · Drone Coverage · Media Training'),
('cta_primary_text', 'View Our Portfolio'),
('cta_secondary_text', 'Book a Service');

-- ──────────────────────────────────────────────
--  DEMO REQUESTS & MESSAGES
-- ──────────────────────────────────────────────
INSERT IGNORE INTO service_requests (name, email, service_type, message, status) VALUES
('Abubakar Lawal', 'abubakar@example.com', 'Documentary Filmmaking', 'I would like to discuss a documentary about local agriculture.', 'pending'),
('Grace Ojo', 'grace@example.com', 'Photography', 'Wedding photography inquiry for next month.', 'in_progress');

INSERT IGNORE INTO contact_messages (name, email, subject, message, status) VALUES
('John Doe', 'john@example.com', 'Partnership Inquiry', 'Interested in partnering with Nass Media for a future project.', 'unread'),
('Jane Smith', 'jane@example.com', 'Feedback', 'Love your recent documentary on the Sahel!', 'read');
