# Education Management System - Main Features

## 🎯 **Core Features Overview**

### **1. Public-Facing Website**
- **Home Page**: Hero section with statistics, program highlights, and call-to-action sections
- **Programs Catalog**: Dynamic program listings with filtering, pricing, duration, and class type information
- **Contact Page**: Interactive contact form with Livewire validation
- **About Page**: Information about the tuition center
- **FAQ Page**: Frequently asked questions section
- **Enrollment Page**: Public enrollment form for new student applications
- **Responsive Design**: Modern UI built with Tailwind CSS, fully responsive across devices

### **2. Program Management System**
- **CRUD Operations**: Create, Read, Update, Delete programs
- **Program Attributes**:
  - Name, description, subject type (Computer Science, System Design, Accounting, Business Studies)
  - Class type (Face-to-face, Online, Hybrid)
  - Duration, pricing (RM currency)
  - Active/Inactive status toggle
- **Dynamic Icon System**: Font Awesome icons based on subject type
- **Program Filtering**: Filter by subject type and status
- **Navigation Badges**: Real-time count of active programs with color-coded status indicators

### **3. Student Enrollment System**
- **Enrollment Application Form**: Comprehensive form capturing:
  - Student information (name, date of birth, grade level)
  - Parent/Guardian details (name, email, phone, address, emergency contact)
  - Program selection with automatic fee calculation
  - Enrollment status tracking
- **Enrollment Workflow**:
  - **Status Management**: New → Reviewing → Approved/Rejected → Active → Completed/Dropped
  - **Payment Status Tracking**: Pending, Paid, Overdue, Partial, Waived
  - **Review System**: Assign reviewers, add notes, track review dates
  - **Automatic Student Creation**: Creates student record upon approval
- **Bulk Operations**: Approve multiple enrollments at once
- **Advanced Filtering**: Filter by status, payment status, date ranges
- **Quick Actions**: Review, Approve, Reject, Activate with one-click actions

### **4. Student Management**
- **Student Records**: Complete student database with:
  - Personal information (name, DOB, grade level)
  - Contact details (email, phone)
  - Parent/Guardian information
  - Enrollment history
- **Student-Program Relationships**: Many-to-many relationship tracking which students are enrolled in which programs
- **Status Tracking**: Active, inactive, completed status management

### **5. Lead Management (Enquiries)**
- **Contact Form Integration**: Livewire-powered contact form with:
  - Real-time validation
  - Field validation (name, email, phone, interest, message)
  - Success feedback
  - Program interest selection
- **Enquiry Management**:
  - View, edit, and manage all enquiries
  - Search and filter by interest/subject
  - Date range filtering
  - Quick actions (Email, WhatsApp integration)
- **Quick Communication**:
  - One-click email links
  - WhatsApp integration with phone number formatting
  - Copy-to-clipboard functionality for contact details
- **Export Functionality**: Bulk export enquiries to CSV format

### **6. Analytics Dashboard**
- **Statistics Overview Widget**:
  - Total enquiries count
  - Weekly enquiries tracking
  - Daily enquiries count
  - Most popular subject identification
  - Visual charts and trends
- **Subject Distribution Chart**: Doughnut chart showing enquiry distribution by subject
- **Enquiries Per Day Chart**: Line chart tracking daily enquiry trends (last 7 days)
- **Latest Enquiries Table**: Real-time widget showing 5 most recent enquiries with quick access
- **Navigation Badges**: Real-time counts on navigation items with color-coded status indicators

### **7. Admin Panel (Filament)**
- **User Authentication**: Secure admin access
- **Resource Management**: Complete CRUD interface for:
  - Programs
  - Students
  - Enrollments
  - Enquiries
- **Advanced Table Features**:
  - Searchable columns
  - Sortable columns
  - Toggleable columns
  - Bulk actions
  - Custom filters
  - Date formatting with relative time (e.g., "2 hours ago")
- **Form Validation**: Comprehensive form validation with error messages
- **Notifications**: Success/warning notifications for actions
- **Color-Coded Badges**: Visual status indicators throughout the interface

### **8. Technical Features**
- **Laravel Framework**: Modern PHP framework with MVC architecture
- **Filament Admin Panel**: Elegant admin interface built on Filament
- **Livewire Components**: Interactive frontend components without JavaScript
- **Eloquent ORM**: Database relationships and query optimization
- **Database Migrations**: Version-controlled database schema
- **Model Relationships**:
  - Programs ↔ Students (Many-to-Many via Enrollments)
  - Programs → Enrollments (One-to-Many)
  - Students → Enrollments (One-to-Many)
- **Tailwind CSS**: Utility-first CSS framework for modern UI
- **Responsive Design**: Mobile-first approach with breakpoints

### **9. User Experience Features**
- **Real-time Updates**: Livewire provides instant feedback
- **Form Validation**: Client-side and server-side validation
- **Status Indicators**: Color-coded badges for quick status recognition
- **Search Functionality**: Quick search across multiple fields
- **Filtering Options**: Advanced filtering for data management
- **Export Capabilities**: CSV export for data analysis
- **Copy-to-Clipboard**: Quick copy functionality for contact information
- **Navigation Badges**: Real-time count indicators on menu items

### **10. Business Logic Features**
- **Automatic Fee Calculation**: Program price automatically populated in enrollment
- **Status Workflow Management**: Enforced status transitions
- **Review Tracking**: Track who reviewed and when
- **Rejection Reason Tracking**: Document reasons for enrollment rejections
- **Date Tracking**: Start date, end date, enrollment date tracking
- **Payment Status Management**: Comprehensive payment tracking system

---

## 📊 **Key Statistics & Metrics**
- Real-time dashboard widgets showing:
  - Total enquiries
  - Weekly/daily enquiry counts
  - Most popular subjects
  - Active program counts
  - Pending enrollment counts

## 🔐 **Security & Data Management**
- User authentication system
- Secure form submissions
- Data validation and sanitization
- Relationship integrity through Eloquent ORM
- Soft delete capabilities (where applicable)

## 🎨 **Design & UI**
- Modern gradient designs
- Smooth hover animations
- Responsive grid layouts
- Icon integration (Font Awesome)
- Color-coded status indicators
- Professional card-based layouts
