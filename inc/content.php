<?php
/**
 * Wording and lists used by more than one page, or by the moving parts.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

/** Homepage film: second the clip starts, place name. */
function tjc_clips() {
	return [
		[ '0', 'Chiang Mai, Thailand' ],
		[ '3.8', 'Komodo Islands, Indonesia' ],
		[ '7.4', 'Guatapé, Colombia' ],
		[ '10.6', 'Lan Ha Bay, Vietnam' ],
		[ '13.2', 'Tolantongo, Mexico' ],
	];
}

/** "Tell me what you need": button, heading, words, link words, link, photo, description, focus. */
function tjc_needs() {
	return [
		[ 'A trip', 'The Signature Itinerary', 'You’ve got your people. I’ll plan the trip. A day-by-day journey for couples, solo travellers or families, with hotels, transfers, guides and tables all arranged. Design fees start from £350 ($500).', 'Plan my trip', 'trip', 'jetty', 'A wooden jetty over turquoise water', '50% 60%' ],
		[ 'A hotel', 'The Hotel Edit', 'Send me your dates, your budget and what matters to you. I’ll come back with a shortlist, book your favourite and request the extras. There’s no design fee.', 'Find me a hotel', 'hotel', 'lobby', 'Marble and velvet hotel lobby', '50% 70%' ],
		[ 'Flights', 'The Ticketing Desk', 'Flights, transfers and the logistics between them, found and booked for you.', 'Sort my flights', 'flights', 'lounge', 'A quiet airport lounge', '50% 60%' ],
		[ 'A celebration', 'Private Groups and Celebrations', 'You bring the people. I’ll handle the rest. Milestone birthdays, hen weekends, weddings abroad and family reunions, from ten guests.', 'Tell me who’s coming', 'trip', 'birthday', 'Champagne being poured next to a birthday cake', '50% 40%' ],
		[ 'Business travel', 'Corporate Travel and Events', 'Team retreats, offsites, client events and day-to-day travel, with one person who knows your team and picks up when plans change.', 'Tell me about your team', 'trip', 'car', 'A black chauffeur car on a city street', '50% 80%' ],
		[ 'Ongoing help', 'The Enjoyment Club', 'A private membership for people with more going on than hours to run it. I look after your travel and the life around it.', 'See the membership', 'club', 'court', 'Steph sitting in a tented hotel courtyard', '60% 62%' ],
	];
}

/** Client words, who said them. */
function tjc_quotes() {
	return [
		[ 'Steph helped me navigate almost everything a traveller considers a nightmare, including a stolen passport in a foreign country where we didn’t speak the language. We needed an emergency visa and an emergency passport, sorted within 24 to 36 hours.', 'Ron S, West Virginia' ],
		[ 'Steph gave me the feeling that I could truly enjoy my holiday because everything was taken care of. Even when things go awry, Steph made sure the experience was seamless.', 'Anca B, Vancouver' ],
		[ 'You took the stress off me and saved me time. Your knowledge made the whole process feel effortless.', 'Vash N, Scotland' ],
		[ 'How streamlined the planning and booking process can actually be. I was contacted every step of the way.', 'Sam S, London' ],
	];
}

/**
 * The Client Love page. Clients' own words: shorten them, but don't reword them.
 * 'photo' is a name in inc/photos.php. Until the photo is there, only the words
 * show. Use a photo of the person who wrote the review, or of their trip.
 */
function tjc_love() {
	return [
		[
			'quote' => 'She genuinely took our preferences into account when making recommendations. She didn’t just book something generic. We’d happily use her again and wouldn’t hesitate to recommend her to anyone looking for a travel advisor who puts in the work.',
			'name'  => 'Jermaine R',
			'what'  => 'Hotel stay, October 2025',
			'photo' => 'love-jermaine',
			'alt'   => 'Jermaine on the trip',
			'focus' => '50% 50%',
		],
		[
			'quote' => 'Her processes are smooth, intuitive, and clearly structured, which made it effortless for our team and our guests to follow along and stay informed at every stage. We would gladly work with Steph again.',
			'name'  => 'Jessica Togun, CIMA Events',
			'what'  => 'Travel and logistics for events',
			'photo' => 'love-jessica',
			'alt'   => 'Jessica at an event',
			'focus' => '50% 50%',
		],
		[
			'quote' => 'Thank you for being different. Your personality really allows you and your services to stand out compared to others I’ve come across in the past. I can’t wait to book my next travels with you again.',
			'name'  => 'Sam S, producer and sound engineer, London',
			'what'  => 'Business trip to Faro',
			'photo' => 'love-sam',
			'alt'   => 'Sam on the trip',
			'focus' => '50% 50%',
		],
		[
			'quote' => 'Better organisation, transport is always ready and waiting anywhere we land. Everything just flows better.',
			'name'  => 'Big J Music', // Ask before naming the band he was touring with.
			'what'  => 'Flights, hotels and transfers for a live band’s back-to-back shows in Italy and Spain',
			'photo' => 'love-bigj',
			'alt'   => 'Big J on tour',
			'focus' => '50% 50%',
		],
	];
}

/** How it works. */
function tjc_steps() {
	return [
		[ 'Tell me', 'Send me the brief: where, when, who’s coming and what you’d like to spend.' ],
		[ 'We talk', 'We go through it on a call. I want to know how you’d like to feel as well as where you’d like to go.' ],
		[ 'I design', 'You get options and a plan. We change it until it’s right, then I book it.' ],
		[ 'You enjoy', 'You travel, and I’m on hand before you go and while you’re away.' ],
	];
}

/** The Enjoyment Club life areas. */
function tjc_areas() {
	return [
		[ 'Appointments and health admin', 'Doctor, dentist, optician and vet, booked and followed up for you or your parents.' ],
		[ 'Household and home', 'Cleaners, repairs, contractors, deliveries and pet care.' ],
		[ 'School and childcare admin', 'Term dates, clubs, forms and cover, kept in one place.' ],
		[ 'Money admin and renewals', 'Insurance, MOT, passports and subscriptions tracked. Bills and refunds chased.' ],
		[ 'Occasions and gifting', 'Birthdays, hosting, gifts, cards and Christmas.' ],
		[ 'Research and errands', 'The best of anything, found and compared.' ],
	];
}

/** The Enjoyment Club levels. */
function tjc_levels() {
	return [
		[ 'Foundation', 'Two life areas, plus a trip a quarter.' ],
		[ 'Signature', 'Four life areas, plus a trip a month. Suits most members.' ],
		[ 'Bespoke', 'All six life areas, run proactively, plus up to two trips a month.' ],
	];
}

/** About page photos: photo, caption, description, focus. */
function tjc_polaroids() {
	return [
		[ 'ait-benhaddou', 'Aït Benhaddou, Morocco', 'Steph in an orange headscarf with her Morocco partner', '50% 38%' ],
		[ 'colombia', 'Guatapé, Colombia', 'Steph in orange holding up a Colombian flag', '70% 50%' ],
		[ 'thailand', 'Chiang Mai, Thailand', 'Steph at a temple overlooking Chiang Mai', '50% 40%' ],
		[ 'cook', 'Cooking class, Bali', 'Steph laughing with a slotted spoon at a cooking class in Bali', '50% 12%' ],
		[ 'peru', 'Sacred Valley, Peru', 'Steph in a red woven poncho next to a llama', '60% 62%' ],
		[ 'vietnam', 'Hanoi, Vietnam', 'Steph laughing on the back of a motorbike in Hanoi', '50% 50%' ],
		[ 'quad', 'The Sahara, Morocco', 'Steph on a quad bike in the desert with both arms in the air', '50% 30%' ],
		[ 'argentina', 'Iguazú Falls, Argentina', 'Steph in a blue poncho beside Iguazú Falls', '60% 20%' ],
		[ 'kayak', 'Komodo Islands, Indonesia', 'The view from a red kayak over clear water', '50% 72%' ],
		[ 'gate', 'Seville, Spain', 'Steph leaning in a wrought iron gateway', '95% 50%' ],
		[ 'maras', 'Maras salt pans, Peru', 'Steph and a local partner at the Maras salt pans in Peru', '62% 66%' ],
		[ 'machu', 'Machu Picchu, Peru', 'Steph and her group at Machu Picchu', '62% 70%' ],
		[ 'boat', 'Komodo Islands, Indonesia', 'Steph smiling on a boat above clear turquoise water', '50% 40%' ],
	];
}

/** The logos in the still row on Services. Eight fit one line on a computer. */
function tjc_partners_known() {
	return [ 'virtuoso', 'four-seasons', 'rosewood', 'mandarin-oriental', 'the-peninsula', 'belmond', 'one-only', 'the-leading-hotels-of-the-world' ];
}

/** Hotel partner logos in assets/partners. */
function tjc_partners() {
	return [
		[ 'virtuoso', 'Virtuoso' ],
		[ 'four-seasons', 'Four Seasons' ],
		[ 'rosewood', 'Rosewood' ],
		[ 'the-leading-hotels-of-the-world', 'The Leading Hotels of the World' ],
		[ 'oetker-collection', 'Oetker Collection' ],
		[ 'dorchester-collection', 'Dorchester Collection' ],
		[ 'belmond', 'Belmond' ],
		[ 'one-only', 'One&Only' ],
		[ 'design-hotels', 'Design Hotels' ],
		[ 'hyatt-prive', 'Hyatt Privé' ],
		[ 'hilton-impresario', 'Hilton Impresario' ],
		[ 'ihg', 'IHG' ],
		[ 'jumeirah', 'Jumeirah' ],
		[ 'the-standard', 'The Standard' ],
		[ 'firmdale-hotels', 'Firmdale Hotels' ],
		[ 'small-luxury-hotels', 'Small Luxury Hotels' ],
		[ 'preferred-hotels', 'Preferred Hotels' ],
		[ 'relais-chateaux', 'Relais & Châteaux' ],
		[ 'les-domaines-de-fontenille', 'Les Domaines de Fontenille' ],
		[ 'coolrooms', 'Coolrooms' ],
		[ 'kempinski-club-1897', 'Kempinski Club 1897' ],
		[ 'couture-by-langham', 'Couture by Langham' ],
		[ 'rocco-forte', 'Rocco Forte' ],
		[ 'mandarin-oriental', 'Mandarin Oriental' ],
		[ 'the-peninsula', 'The Peninsula' ],
	];
}
