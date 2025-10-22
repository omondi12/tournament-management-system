# Tournament Management System

A comprehensive Laravel-based tournament management system with team management, match tracking, and automated point allocation.

## Features

### Core Features
- **Team Management**: Create and manage teams with exactly 5 members each
- **Team Leaders**: Each team must have one designated team leader
- **Match System**: Create matches between teams with individual player assignments
- **Points Tracking**: Automatic or manual point allocation for teams and players
- **Dashboard**: Real-time statistics and leaderboards
- **Settings**: Configurable point system and auto-allocation toggle

### Points System
- **Win**: 3 points (default, configurable) awarded to both team and player
- **Draw**: 1 point (default, configurable) awarded to both teams and players
- **Loss**: 0 points, but match statistics are tracked
- **Auto-Allocation**: Optional automatic point distribution when match results are updated

### Key Requirements
- Each team must have exactly 5 members
- One member per team must be designated as team leader
- Admin (Referee) has full control over team creation and point allocation
- Teams and individual players maintain separate point totals

## Technology Stack

- **Backend**: Laravel 12.x / PHP 8.4
- **Database**: MySQL
- **Frontend**: Blade Templates + Tailwind CSS
- **Icons**: Font Awesome 6

## Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 5.7 or higher
- Node.js & NPM (optional, for asset compilation)

### Quick Start

1. **Clone the repository**
```bash
   cd tournament-system
```

2. **Run the installation script**
```bash
   ./install.sh
```

3. **Start the server**
```bash
   php artisan serve
```

4. **Visit the application**
```
   http://localhost:8000
```

### Manual Installation

See [SETUP.md](SETUP.md) for detailed installation instructions.

## Default Credentials

**Admin Account:**
- Email: `admin@tournament.com`
- Password: `password`

**Sample Users:**
- All sample team members have password: `password`

## Usage Guide

### 1. Dashboard
- View tournament statistics
- Top teams leaderboard
- Top players leaderboard
- Recent matches overview

### 2. Team Management

#### Creating a Team
1. Navigate to **Teams** > **Create Team**
2. Enter team name and description
3. Add team members (must add exactly 5)
4. Designate one member as team leader

#### Adding Members
- Select existing users from dropdown, OR
- Create new users directly from the team page
- Check "Make this member the team leader" for the leader
- Default password for new users: `password123`

### 3. Match Management

#### Creating a Match
1. Navigate to **Matches** > **Create Match**
2. Select Team 1 and a player from Team 1
3. Select Team 2 and a player from Team 2
4. Set match date/time (optional)
5. Add notes (optional)
6. Submit to create match

#### Updating Match Results
1. Go to match details page
2. Enter scores for both teams
3. Select result (Team 1 Win / Team 2 Win / Draw)
4. Click "Update Result"
5. Points are allocated automatically if auto-allocation is enabled

#### Manual Point Allocation
If auto-allocation is disabled:
1. Update the match result first
2. Click "Allocate Points Now" button
3. Points will be distributed based on the result

### 4. Settings Configuration

#### Auto-Allocation Toggle
- **Enabled**: Points automatically allocated when match results are updated
- **Disabled**: Admin must manually allocate points after each match

#### Points Configuration
- **Points for Win**: Default 3 points (customizable)
- **Points for Draw**: Default 1 point (customizable)
- Points are awarded to BOTH the team AND the individual player

## Database Structure

### Users Table
- Stores admins, team leaders, and team members
- Fields: name, email, password, role, team_id, is_team_leader, points

### Teams Table
- Stores team information and statistics
- Fields: name, description, points, wins, draws, losses

### Matches Table
- Stores match information and results
- Fields: team1_id, team2_id, team1_player_id, team2_player_id, result, scores, date

### Settings Table
- Stores system configuration
- Fields: key, value
- Keys: auto_allocate_points, points_for_win, points_for_draw

## Available Commands

### Setup Commands
```bash
# Initial setup with sample data
php artisan tournament:setup

# Fresh install (drops all tables)
php artisan tournament:setup --fresh
```

### Standard Laravel Commands
```bash
# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## API Endpoints

### Web Routes
- `GET /` - Dashboard
- `GET /teams` - Team list
- `GET /teams/create` - Create team form
- `POST /teams` - Store new team
- `GET /teams/{team}` - Team details
- `POST /teams/{team}/add-member` - Add member to team
- `DELETE /teams/{team}/remove-member/{user}` - Remove member
- `DELETE /teams/{team}` - Delete team
- `GET /matches` - Match list
- `GET /matches/create` - Create match form
- `POST /matches` - Store new match
- `GET /matches/{match}` - Match details
- `POST /matches/{match}/update-result` - Update match result
- `POST /matches/{match}/allocate-points` - Manual point allocation
- `GET /settings` - Settings page
- `POST /settings` - Update settings

### AJAX Endpoints
- `GET /api/team-members/{teamId}` - Get team members (JSON)

## Customization

### Changing Point Values
1. Navigate to **Settings**
2. Modify "Points for Win" and "Points for Draw"
3. Save settings
4. New values apply to all future matches

### Team Size Requirements
To change the team size requirement (currently 5 members):
1. Edit `app/Models/Team.php`
2. Modify the `isFull()` method
3. Update validation in `TeamController.php`
4. Update views to reflect new requirement

## Security Notes

- All passwords are hashed using bcrypt
- CSRF protection enabled on all forms
- Input validation on all user submissions
- SQL injection protection via Eloquent ORM

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check `.env` database credentials
   - Ensure MySQL service is running
   - Verify database exists

2. **Migration Errors**
   - Run `php artisan migrate:fresh` to reset database
   - Check MySQL version compatibility

3. **Styling Not Loading**
   - Ensure internet connection (Tailwind CDN)
   - Check browser console for errors

4. **Team Members Not Loading**
   - Check browser console for AJAX errors
   - Verify route is accessible: `/api/team-members/{teamId}`

## License

This project is open-source and available for educational and commercial use.

## Support

For issues or questions:
1. Check the troubleshooting section
2. Review Laravel documentation: https://laravel.com/docs
3. Check Tailwind CSS documentation: https://tailwindcss.com/docs

---

Version: 1.0.0  
Last Updated: October 2025
