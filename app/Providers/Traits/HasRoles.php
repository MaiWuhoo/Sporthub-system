<?php
namespace App\Providers\Traits;

trait HasRoles
{
    /**
     * Get the role of the user.
     *
     * @return string
     */
    public function roles(): bool
    {
        return $this->role;
    }

    /**
     * Check if the user is an admin.
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if the user is a sport enthusiast.
     *
     * @return bool
     */
    public function isSportEnthusiast(): bool
    {
        return $this->hasRole('sport_enthusiast');
    }

    /**
     * Check if the user is a sport organizer.
     *
     * @return bool
     */
    public function isSportOrganizer(): bool
    {
        return $this->hasRole('sport_organizer');
    }

    public function isCommunityManager(): bool
    {
        return $this->hasRole('community_manager');
    }

    /**
     * Check if the user has a specific role.
     *
     * @param  string  $role
     * @return bool
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }
}
