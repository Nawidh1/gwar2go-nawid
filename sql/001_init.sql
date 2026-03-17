-- Gear2Go initial schema (Supabase Postgres)
-- Run this in Supabase SQL Editor.

create extension if not exists pgcrypto;

create table if not exists users (
  id uuid primary key default gen_random_uuid(),
  email text not null unique,
  password_hash text not null,
  display_name text not null,
  email_verified_at timestamptz null,
  created_at timestamptz not null default now()
);

create table if not exists email_verifications (
  user_id uuid not null references users(id) on delete cascade,
  token_hash text not null,
  expires_at timestamptz not null,
  created_at timestamptz not null default now(),
  primary key (user_id)
);

create index if not exists idx_email_verifications_token_hash on email_verifications(token_hash);

create table if not exists listings (
  id uuid primary key default gen_random_uuid(),
  owner_user_id uuid not null references users(id) on delete cascade,
  title text not null,
  description text not null,
  category text not null,
  price_per_day numeric(10,2) not null,
  location_text text not null,
  lat double precision null,
  lng double precision null,
  photos jsonb not null default '[]'::jsonb,
  status text not null default 'available',
  created_at timestamptz not null default now()
);

create index if not exists idx_listings_status_created_at on listings(status, created_at desc);
create index if not exists idx_listings_category on listings(category);
create index if not exists idx_listings_owner on listings(owner_user_id);

create table if not exists messages (
  id uuid primary key default gen_random_uuid(),
  listing_id uuid not null references listings(id) on delete cascade,
  from_user_id uuid not null references users(id) on delete cascade,
  to_user_id uuid not null references users(id) on delete cascade,
  body text not null,
  created_at timestamptz not null default now(),
  read_at timestamptz null
);

create index if not exists idx_messages_to_user_created_at on messages(to_user_id, created_at desc);
create index if not exists idx_messages_listing_created_at on messages(listing_id, created_at desc);

create table if not exists reviews (
  id uuid primary key default gen_random_uuid(),
  reviewer_user_id uuid not null references users(id) on delete cascade,
  reviewed_user_id uuid not null references users(id) on delete cascade,
  rating int not null check (rating >= 1 and rating <= 5),
  comment text not null,
  status text not null default 'pending',
  created_at timestamptz not null default now()
);

create index if not exists idx_reviews_reviewed_status_created_at on reviews(reviewed_user_id, status, created_at desc);

