# Portfolio Website - Setup & Customization Guide

## 🎉 Your Portfolio is Ready!

Your professional portfolio website has been successfully created and is now running at:
**http://127.0.0.1:8000**

---

## 📋 What's Included

### ✅ Sections Created:
1. **Hero Section** - Eye-catching introduction with your name, title, and tagline
2. **About Section** - Professional bio and download CV button
3. **Skills Section** - Categorized tech stack showcase
4. **Projects Section** - Portfolio projects with placeholder content
5. **Experience Section** - Timeline of work experience
6. **Certifications Section** - Professional certifications display
7. **Contact Section** - Working contact form and social media links
8. **Responsive Navigation** - Sticky navbar with smooth scroll
9. **Footer** - Copyright and credits

### 🎨 Features:
- ✅ Purple gradient theme (your favorite color!)
- ✅ Dark mode design
- ✅ Smooth scroll animations
- ✅ Fully responsive (mobile, tablet, desktop)
- ✅ Alpine.js for interactions
- ✅ Tailwind CSS for styling
- ✅ Working contact form
- ✅ Social media integration

---

## 🔧 How to Customize Your Content

### 1. **Update Your Photo**
Replace the placeholder avatar in the About section:
- Add your photo to `public/images/` folder (create if doesn't exist)
- Edit `resources/views/portfolio.blade.php` around line 136-143
- Replace the SVG placeholder with:
```html
<img src="{{ asset('images/your-photo.jpg') }}" alt="Aditya Sase" class="w-full h-full rounded-2xl object-cover">
```

### 2. **Update Work Experience**
Edit `resources/views/portfolio.blade.php` starting at line 390:
- Replace company names, positions, dates, and achievements
- Add or remove experience items as needed

### 3. **Update Projects**
Edit `resources/views/portfolio.blade.php` starting at line 280:
- Replace project titles, descriptions, and tech stacks
- Add project screenshots to `public/images/projects/`
- Update Live Demo and GitHub links

### 4. **Update Certifications**
Edit `resources/views/portfolio.blade.php` starting at line 510:
- Replace placeholder certifications with your actual ones
- Add or remove certification cards as needed

### 5. **Add Your CV/Resume**
- Place your CV file in `public/files/` folder (create if doesn't exist)
- Update the download link in About section (line 167):
```html
<a href="{{ asset('files/your-cv.pdf') }}" download class="...">
```

### 6. **Customize Tagline**
The current tagline is: "Crafting scalable, high-performance web applications with modern technologies and best practices"

To change it, edit line 92 in `resources/views/portfolio.blade.php`

---

## 🚀 Running the Portfolio

### Development Mode:
```bash
# Terminal 1 - Start Laravel server
php artisan serve

# Terminal 2 - Watch for CSS/JS changes (optional)
npm run dev
```

### Production Build:
```bash
# Build optimized assets
npm run build

# Then serve with Laravel
php artisan serve
```

---

## 📧 Contact Form Setup

The contact form is already functional! Messages are validated but not sent yet.

### To Enable Email Sending:
1. Configure your `.env` file with mail settings:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Aditya Sase"
```

2. Update `routes/web.php` (line 9-21) to send emails using Laravel's Mail facade

---

## 🎨 Customizing Colors

The portfolio uses a purple theme. To change colors:

Edit `resources/css/app.css` (lines 13-24) to modify the color palette:
```css
--color-primary-500: #a855f7; /* Main purple color */
--color-primary-600: #9333ea; /* Darker purple */
```

Or use Tailwind's color classes in the HTML.

---

## 📱 Social Media Links

Your social media links are already configured:
- LinkedIn: https://www.linkedin.com/in/sase-aditya-237285169
- Instagram: https://www.instagram.com/sase_aditya/
- WhatsApp: +62 812-4997-1861
- Email: adityasase@gmail.com

To update, edit the links in `resources/views/portfolio.blade.php`

---

## 🌐 Deployment

### Option 1: Traditional Hosting
1. Upload files to your hosting server
2. Point domain to `public` folder
3. Run `composer install --optimize-autoloader --no-dev`
4. Run `npm run build`
5. Set proper permissions for `storage` and `bootstrap/cache`

### Option 2: Vercel/Netlify (Static Export)
1. Build assets: `npm run build`
2. Deploy the `public` folder

### Option 3: Laravel Forge/Vapor
Follow Laravel's official deployment guides

---

## 📝 Next Steps

1. ✅ **Replace placeholder content** with your actual data
2. ✅ **Add your photo** and CV file
3. ✅ **Add project screenshots** for better visual appeal
4. ✅ **Test contact form** functionality
5. ✅ **Customize colors** if needed
6. ✅ **Add Google Analytics** (optional)
7. ✅ **Deploy to production**

---

## 🛠️ Tech Stack

- **Backend:** Laravel 12
- **Frontend:** Tailwind CSS 4 + Alpine.js
- **Build Tool:** Vite
- **Icons:** SVG (inline)
- **Fonts:** Google Fonts (Inter + Fira Code)

---

## 📞 Need Help?

If you need to make changes or have questions:
1. All main content is in `resources/views/portfolio.blade.php`
2. Styles are in `resources/css/app.css`
3. Routes are in `routes/web.php`

---

## 🎯 Tips for Best Results

1. **Use high-quality images** for projects and profile photo
2. **Keep descriptions concise** and impactful
3. **Update regularly** with new projects and skills
4. **Test on multiple devices** before deploying
5. **Optimize images** for faster loading

---

**Your portfolio is ready to impress! 🚀**

Good luck with your job search and projects!

