# Perfume Brand E-Commerce Website Specification

## 1. Project Overview

**Project Name:** Luxe Essence - Premium Perfume E-Commerce
**Project Type:** Full-stack E-Commerce Web Application
**Core Functionality:** A visually stunning e-commerce platform for a luxury perfume brand featuring a premium frontend customer-facing website and a powerful, professional admin panel with complete website control.
**Target Users:** Luxury perfume buyers (frontend) and store administrators (backend)

---

## 2. Technology Stack

- **Framework:** Laravel 12
- **Database:** MySQL
- **Frontend:** Bootstrap 5 + Custom CSS
- **JavaScript:** Vanilla JS with Bootstrap 5 JS + Chart.js
- **Icons:** Bootstrap Icons + Font Awesome 6
- **Charts:** Chart.js for Analytics

---

## 3. UI/UX Specification

### 3.1 Color Palette

| Color | Hex Code | Usage |
|-------|----------|-------|
| Primary Gold | #D4AF37 | Main accent, buttons, highlights |
| Primary Gold Dark | #B8860B | Hover states, secondary accents |
| Deep Black | #1A1A1A | Primary background, text |
| Rich Burgundy | #722F37 | Secondary accent, cards |
| Champagne | #F7E7CE | Light backgrounds, subtle highlights |
| Pearl White | #FAFAFA | Card backgrounds, light sections |
| Soft Pink | #E8D5D5 | Decorative backgrounds |
| Rose Gold | #B76E79 | Accent elements |
| Dark Charcoal | #2D2D2D | Footer, dark sections |

### 3.2 Typography

- **Primary Font:** 'Inter' (admin) / 'Playfair Display' (frontend headings)
- **Secondary Font:** 'Montserrat' / 'Inter' (body text)
- **Logo Font:** 'Cinzel' (brand name) - luxury serif

### 3.3 Layout Structure

**Admin Panel (Professional Design):**
- Collapsible sidebar with icon-only mode
- Dark/Light theme toggle with localStorage persistence
- Top bar with quick stats, search, and notifications
- Dashboard with animated statistics cards
- Data tables with search, filter, and bulk actions
- Modal forms for CRUD operations
- Notification panel
- Security status indicator

**Frontend (Customer-facing):**
- Fixed elegant header with navigation
- Hero section with auto-play slider
- Dynamic product sections
- Newsletter subscription
- Premium footer with multiple columns

---

## 4. Admin Panel - Professional Features

### 4.1 Theme & Layout

**Dark/Light Mode Toggle:**
- Smooth theme switching with CSS variables
- Persists preference in localStorage
- Mobile-responsive toggle button
- All components adapt to theme

**Sidebar Collapse:**
- Full width (280px) / Collapsed (80px) toggle
- Icon-only mode when collapsed
- Persists state in localStorage
- Smooth animations
- Mobile-responsive behavior

**Quick Stats Bar:**
- Real-time product/order/customer counts
- Always visible in top bar
- Responsive display

### 4.2 Dashboard

**Statistics Cards:**
- Total Revenue with monthly comparison
- Total Orders with today's count
- Total Products with active count
- Total Customers with unique buyers
- Progress bars showing percentages
- Animated shimmer effects

**Order Status Visualization:**
- Doughnut chart using Chart.js
- Status breakdown with percentages
- Color-coded badges

**Quick Actions Grid:**
- Add Product, Add Category, Create Coupon
- Manage Orders, SEO Tools, View Website
- Icon-based action cards
- Hover animations

**System Status Panel:**
- Database connection status
- Storage availability
- Security status indicator
- Laravel & PHP version

**Security Panel:**
- SSL Certificate status
- Admin Access protection
- Secure Password indicator
- Link to Security Settings

### 4.3 Product Management (Advanced)

**Features:**
- Full CRUD with tabbed modal interface
- Multi-image gallery support
- Product variants (color, size)
- Rich long descriptions with HTML support
- Complete SEO fields (meta title, description, keywords)
- Bulk import/export (CSV, JSON)
- Stock management with low stock alerts
- Featured & Bestseller flags
- SKU and dimensions tracking
- Status toggle (active/inactive)

**Product Tabs:**
- Basic Info (name, category, description)
- Pricing (price, compare price, discount %)
- Inventory (stock, SKU, weight, dimensions)
- SEO (meta title, description, keywords, long description)
- Images (primary image, gallery)
- Advanced (status, brand, featured flags)

### 4.4 Order Management (Complete Lifecycle)

**Order Statuses:**
- Pending (yellow) - Awaiting processing
- Processing (blue) - Being prepared
- Shipped (purple) - In transit
- Delivered (green) - Completed
- Cancelled (red) - Cancelled order

**Features:**
- Order list with status filters
- Order detail view with timeline
- Status update with notes
- Customer information display
- Order items with prices
- Invoice generation (PDF)
- Refund processing capability
- Payment method display (Stripe, PayPal, COD)

### 4.5 SEO Management (Advanced)

**SEO Dashboard:**
- Average SEO score (0-100%)
- Products optimized count
- Categories optimized count
- Bulk actions for quick optimization

**Per-Product SEO:**
- Google Search Preview card
- Character counters with recommendations
- Meta title (255 chars, recommended 50-60)
- Meta description (500 chars, recommended 150-160)
- Meta keywords (comma-separated)
- Long description (rich content)
- SEO score calculation

**Bulk SEO Actions:**
- Auto-generate SEO for all products
- Clear SEO data
- Export SEO report to CSV

### 4.6 Homepage Section Manager

**Controllable Sections:**
- Hero Slider (autoplay, interval, slides)
- Category Grid (title, columns, display)
- Featured Products (title, limit, filter)
- Best Sellers (title, limit)
- New Arrivals (title, limit)
- Promo Banner (title, subtitle, image, link)
- Newsletter (title, enabled/disabled)

**Features:**
- Toggle enable/disable instantly
- Customize titles and limits
- Preview changes live
- Drag-and-drop reordering (future)

### 4.7 Analytics Dashboard

**Revenue Analytics:**
- Line chart with date range (7/30/90/365 days)
- Daily revenue breakdown
- Monthly comparison
- Trend indicators

**Order Analytics:**
- Orders by status doughnut chart
- Status distribution
- Average order value
- Conversion rate tracking (future)

**Product Analytics:**
- Top selling products table
- Sales by category bar chart
- Inventory status
- Low stock alerts

**Customer Analytics:**
- New vs returning customers
- Customer acquisition trends
- Lifetime value tracking (future)

### 4.8 User & Role Management (RBAC)

**Roles:**
- Admin (full access)
- Manager (products, orders, customers)
- Customer (view only)

**Permissions:**
- Products: Create, Read, Update, Delete
- Orders: View, Update Status, Refund
- Customers: View, Export
- Settings: Modify site settings
- Reports: View analytics, Export

**User Management:**
- User list with role badges
- Create/Edit user form
- Role assignment
- Activity status
- Last login tracking

### 4.9 Payment Integration

**Supported Methods:**
- Cash on Delivery (COD)
- Stripe (Credit Card)
- PayPal
- Bank Transfer

**Features:**
- Enable/disable payment methods
- API credentials management
- Payment status tracking
- Transaction history

### 4.10 Security Features

**Authentication:**
- Email/password login
- Remember me functionality
- Password reset via email
- Branded email templates

**Security Settings:**
- Two-Factor Authentication (2FA)
- Login attempt limits
- Session management
- IP whitelisting (future)

**Activity & Monitoring:**
- Audit logs (all admin actions)
- Login history
- Error tracking
- System health monitoring

**Backups:**
- Manual backup creation
- Auto backup scheduling
- Download backups
- Restore from backup
- Cloud storage integration (future)

---

## 5. Frontend Features

### 5.1 Homepage
- Auto-playing hero slider
- Dynamic sections from admin
- Category grid
- Multiple product card styles
- Newsletter subscription

### 5.2 Products Page
- Filter by category, price
- Search functionality
- Sort options
- Pagination

### 5.3 Product Detail
- Image gallery
- Product info & long description
- Add to cart / Buy now
- Related products
- Reviews

### 5.4 Cart & Checkout
- Cart management
- Multiple payment options
- Order confirmation

---

## 6. Database Schema

### Products Table
```sql
id, category_id, name, slug, description, long_description
price, compare_price, discount_percentage
image, stock, sku, weight, length, width, height
status, is_featured, is_bestseller, allow_backorder
view_count, brand
meta_title, meta_description, meta_keywords
colors (JSON), sizes (JSON)
created_at, updated_at
```

### Orders Table
```sql
id, user_id, customer_name, customer_email, customer_phone
shipping_address, total_amount, status, payment_method
payment_status, payment_id
notes, tracking_number
timestamps
```

### Users Table
```sql
id, name, email, email_verified_at, password
is_admin, role_id, is_active
two_factor_secret, two_factor_enabled
last_login_at, login_attempts
timestamps
```

### Roles Table
```sql
id, name, slug, permissions (JSON)
timestamps
```

---

## 7. Animations & Effects

- Theme transition (0.3s ease)
- Sidebar collapse animation
- Card hover lift with shadow
- Progress bar animations
- Chart animations
- Alert slide-in
- Modal fade-in
- Button hover scale

---

## 8. Responsive Breakpoints

- Mobile: < 576px
- Tablet: 576px - 992px
- Desktop: > 992px

---

## 9. Acceptance Criteria

### Core Features
1. ✅ Frontend loads without errors
2. ✅ All pages are fully responsive
3. ✅ Admin panel accessible at /admin
4. ✅ Products can be managed (CRUD)
5. ✅ Categories can be managed (CRUD)
6. ✅ Orders can be viewed and managed
7. ✅ Cart functionality works
8. ✅ Checkout process completes

### Professional Features
9. ✅ Dark/Light theme toggle with persistence
10. ✅ Collapsible sidebar (icon-only mode)
11. ✅ Advanced SEO management with scores
12. ✅ Homepage section manager
13. ✅ Complete order lifecycle
14. ✅ Invoice download capability
15. ✅ Analytics dashboard with charts
16. ✅ Role-based access control
17. ✅ Payment method integration
18. ✅ Security features (2FA ready, audit logs)
19. ✅ Backup management
20. ✅ Modern professional UI/UX

---

## 10. Future Enhancements

- Drag-and-drop homepage builder
- Advanced product variants with images
- Email marketing automation
- SMS notifications
- Multi-language support
- Mobile app integration
- AI-powered recommendations
- Advanced reporting with PDF export
- Affiliate program management
- Loyalty points system
