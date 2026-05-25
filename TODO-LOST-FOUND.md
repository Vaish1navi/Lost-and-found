# FindIt – Smart Lost & Found System (Implementation Checklist)

## 0) Confirm baseline
- [x] Ensure Laravel app boots
- [x] Ensure tests pass (placeholder)

## 1) Architecture & foundations
- [ ] Add module structure (Domain/UseCases/Services/Repositories)
- [ ] Introduce DTOs / service contracts where needed
- [ ] Move business logic out of controllers into services/use-cases
- [ ] Add base Blade layout components (glass UI, dark/light)
- [ ] Configure Alpine.js helpers/components

## 2) Authentication & roles
- [ ] Add roles (Admin/User) + middleware/authorization policies
- [ ] Enforce role checks for admin-only actions
- [ ] Ensure email verification is enabled
- [ ] Profile image upload & validation (already started)
- [ ] (Optional) Social login stubs (Google/GitHub)

## 3) User dashboard + activity
- [ ] Implement real dashboard page (my lost items / my found items)
- [ ] Wire notifications list/read
- [ ] Wire messages inbox/list
- [ ] Wire bookmarks (saved reports)
- [ ] Wire activity logs

## 4) Database layer
- [ ] Ensure relationships are complete for all models
- [ ] Add missing migrations/columns (role, geo, etc.) as needed
- [ ] Seeders & factories for dev/demo

## 5) Search & filter
- [ ] Implement query layer (keyword/category/location/date)
- [ ] Pagination + sorting

## 6) Smart matching system
- [ ] Create matching service (category/keywords/location similarity)
- [ ] Persist match candidates
- [ ] Queue job to compute matches on create/update

## 7) Notifications (in-app + email + realtime)
- [ ] Configure in-app notifications (channels + UI)
- [ ] Configure email notifications
- [ ] Configure broadcasting (Echo + Pusher/WebSockets)
- [ ] Fire events for matching found, new message, claim submitted, admin updates

## 8) Real-time chat system
- [ ] Secure conversation + message authorization
- [ ] Events + broadcasting for new messages
- [ ] UI for chat threads + image/file sharing

## 9) Claims verification workflow
- [ ] Add verification questions + proof upload flow
- [ ] Claims states (pending/approved/rejected/etc.)
- [ ] Admin approval option
- [ ] Notify both sides on status change

## 10) Admin panel (Filament)
- [ ] Install/configure Filament
- [ ] Create Filament resources for users, categories, reports, claims, moderation
- [ ] Analytics dashboard (basic)
- [ ] Category management

## 11) Maps & geolocation (MVP)
- [ ] Add lat/lng storage for lost/found
- [ ] Leaflet/Google Maps integration + pin location fields
- [ ] Nearby suggestions (server-side)

## 12) Advanced features (stubs)
- [ ] OCR/serial recognition service stub + queued job
- [ ] Image similarity matching stub (baseline)
- [ ] QR generation stub
- [ ] Multi-language scaffolding (translations)
- [ ] PWA manifest + service worker
- [ ] Auto-delete expired reports (scheduler)

## 13) REST API (Sanctum)
- [ ] Create routes/api.php (Sanctum auth)
- [ ] API Resources for reports, search/filter, notifications, messaging, admin
- [ ] Admin operations endpoints

## 14) Deployment setup (AWS EC2 + Nginx + Supervisor + Redis)
- [ ] Add env.example for production
- [ ] Nginx config
- [ ] Supervisor configs for queue workers
- [ ] Redis queue + horizon (optional)
- [ ] Cache optimization commands
- [ ] SSL setup instructions
- [ ] Storage linking instructions

## 15) Documentation
- [ ] README.md (installation, env vars, API overview)
- [ ] API docs (endpoints summary)
- [ ] Deployment guide
- [ ] Folder structure explanation

