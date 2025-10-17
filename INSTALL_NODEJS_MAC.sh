#!/bin/bash

################################################################################
# Script untuk Install Node.js di macOS
# Dashboard RS Puri Asih - Vue.js Setup
################################################################################

echo "=================================="
echo "Node.js Installation Script"
echo "Dashboard RS Puri Asih"
echo "=================================="
echo ""

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check if running on macOS
if [[ "$OSTYPE" != "darwin"* ]]; then
    echo -e "${RED}❌ Error: This script is for macOS only${NC}"
    exit 1
fi

echo "🔍 Checking current Node.js installation..."
echo ""

# Check if Node.js already installed
if command -v node &> /dev/null; then
    NODE_VERSION=$(node --version)
    NPM_VERSION=$(npm --version)
    echo -e "${GREEN}✅ Node.js is already installed!${NC}"
    echo "   Node.js version: $NODE_VERSION"
    echo "   NPM version: $NPM_VERSION"
    echo ""
    read -p "Do you want to reinstall/update? (y/n): " -n 1 -r
    echo ""
    if [[ ! $REPLY =~ ^[Yy]$ ]]; then
        echo "Skipping Node.js installation..."
        echo ""
        echo "Continuing with npm install..."
        cd /Users/macbook/Dashboard-Laravel
        npm install
        exit 0
    fi
fi

echo ""
echo "📦 Installing Node.js using Homebrew..."
echo ""

# Check if Homebrew is installed
if ! command -v brew &> /dev/null; then
    echo -e "${YELLOW}⚠️  Homebrew not found. Installing Homebrew first...${NC}"
    echo ""
    /bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
    
    # Add Homebrew to PATH
    echo ""
    echo "Adding Homebrew to PATH..."
    echo 'eval "$(/opt/homebrew/bin/brew shellenv)"' >> ~/.zprofile
    eval "$(/opt/homebrew/bin/brew shellenv)"
else
    echo -e "${GREEN}✅ Homebrew is already installed${NC}"
fi

echo ""
echo "📥 Installing Node.js..."
brew install node

echo ""
echo "🔄 Refreshing environment..."
source ~/.zshrc 2>/dev/null || source ~/.bash_profile 2>/dev/null

echo ""
echo "✅ Verifying installation..."
echo ""

if command -v node &> /dev/null; then
    NODE_VERSION=$(node --version)
    NPM_VERSION=$(npm --version)
    echo -e "${GREEN}✅ Node.js installed successfully!${NC}"
    echo "   Node.js version: $NODE_VERSION"
    echo "   NPM version: $NPM_VERSION"
else
    echo -e "${RED}❌ Installation failed. Please install manually from https://nodejs.org/${NC}"
    exit 1
fi

echo ""
echo "=================================="
echo "Installing NPM Dependencies"
echo "=================================="
echo ""

cd /Users/macbook/Dashboard-Laravel

if [ ! -f "package.json" ]; then
    echo -e "${RED}❌ Error: package.json not found${NC}"
    exit 1
fi

echo "📦 Installing dependencies from package.json..."
npm install

if [ $? -eq 0 ]; then
    echo ""
    echo -e "${GREEN}✅ Dependencies installed successfully!${NC}"
else
    echo ""
    echo -e "${RED}❌ Failed to install dependencies${NC}"
    exit 1
fi

echo ""
echo "🏗️  Building Vite assets..."
npm run build

if [ $? -eq 0 ]; then
    echo ""
    echo -e "${GREEN}✅ Build completed successfully!${NC}"
else
    echo ""
    echo -e "${YELLOW}⚠️  Build failed. You can try 'npm run dev' instead${NC}"
fi

echo ""
echo "=================================="
echo "🎉 Setup Complete!"
echo "=================================="
echo ""
echo "Next steps:"
echo ""
echo "1. For Development (with hot reload):"
echo "   Terminal 1: npm run dev"
echo "   Terminal 2: php artisan serve"
echo ""
echo "2. For Production:"
echo "   npm run build"
echo "   php artisan serve"
echo ""
echo "3. Access dashboard:"
echo "   http://localhost:8000"
echo ""
echo -e "${GREEN}Happy coding! 🚀${NC}"
echo ""

