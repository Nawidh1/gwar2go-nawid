-- Update existing seed listings to Netherlands locations.
-- Run this in Supabase SQL Editor if you already had 002_seed.sql with Moscow data.
-- Updates location_text, lat, lng for listings that match (owner email + title).

update listings l
set location_text = v.location_text, lat = v.lat, lng = v.lng
from (
  values
    ('demo@gear2go.local', 'Performance Surfboard Pro', 'Amsterdam, Centrum', 52.3676, 4.9041),
    ('demo@gear2go.local', 'All-Mountain Ski Set', 'Amsterdam, Zuid', 52.3376, 4.8722),
    ('demo@gear2go.local', 'City Gravel Bike', 'Amsterdam, Jordaan', 52.3732, 4.8798),
    ('anna@gear2go.local', 'Stand-Up Paddle Board', 'Rotterdam, Centrum', 51.9225, 4.4792),
    ('anna@gear2go.local', 'Tennis Racket Pro', 'Rotterdam, Kralingen', 51.9289, 4.5089),
    ('boris@gear2go.local', 'Snowboard + Boots', 'Utrecht, Binnenstad', 52.0907, 5.1214),
    ('boris@gear2go.local', 'Mountain Bike Hardtail', 'Utrecht, Oost', 52.0956, 5.1356),
    ('boris@gear2go.local', 'Hockey Gear Set', 'Den Haag, Centrum', 52.0705, 4.3007),
    ('maria@gear2go.local', 'Kayak Double', 'Den Haag, Scheveningen', 52.1045, 4.2756),
    ('maria@gear2go.local', 'Yoga Mat & Blocks', 'Haarlem, Centrum', 52.3874, 4.6462),
    ('maria@gear2go.local', 'Travel Backpack 40L', 'Leiden, Centrum', 52.1601, 4.4970),
    ('ivan@gear2go.local', 'Cross-Country Skis', 'Eindhoven, Centrum', 51.4416, 5.4697),
    ('ivan@gear2go.local', 'Football + Pump', 'Eindhoven, Woensel', 51.4521, 5.4789),
    ('lisa@gear2go.local', 'Road Bike Carbon', 'Groningen, Centrum', 53.2194, 6.5665),
    ('lisa@gear2go.local', 'Dumbbells Set 2x10kg', 'Maastricht, Centrum', 50.8514, 5.6910),
    ('lisa@gear2go.local', 'Gear Duffel Bag', 'Nijmegen, Centrum', 51.8426, 5.8532)
) as v(owner_email, listing_title, location_text, lat, lng)
join users u on u.email = v.owner_email
where l.owner_user_id = u.id and l.title = v.listing_title;

-- Also set demo user display_name if it was still "Demo Host Moscow"
update users set display_name = 'Demo Host' where email = 'demo@gear2go.local' and display_name = 'Demo Host Moscow';
