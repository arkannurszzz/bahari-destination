#!/bin/bash

echo "================================"
echo "🌊 Wisata Bahari - Backend Setup"
echo "================================"
echo ""

# Check if in correct directory
if [ ! -f "artisan" ]; then
    echo "❌ Error: Must be run from backend directory"
    echo "Run: cd backend && bash setup.sh"
    exit 1
fi

# Check if .env exists
if [ ! -f ".env" ]; then
    echo "📄 Creating .env file from .env.example..."
    cp .env.example .env
    echo "✅ .env created"
fi

echo ""
echo "📦 Installing PHP dependencies..."
composer install

echo ""
echo "🔑 Generating application key..."
php artisan key:generate

echo ""
echo "🧹 Clearing config cache..."
php artisan config:clear
php artisan cache:clear

echo ""
echo "🔗 Creating storage symlink for image uploads..."
php artisan storage:link

echo ""
echo "🗄️  Running migrations..."
php artisan migrate:fresh

echo ""
echo "🌱 Seeding database with 10 destinations..."
php artisan db:seed --class=WisataSeeder

echo ""
echo "✅ Setup complete!"
echo ""
echo "📊 Database Stats:"
php artisan tinker --execute="echo 'Total destinations: ' . App\Models\Wisata::count() . PHP_EOL;"

echo ""
echo "🚀 To start the server, run:"
echo "  php artisan serve"
echo ""
echo "Then visit: http://localhost:8000/api/wisata"
echo ""
