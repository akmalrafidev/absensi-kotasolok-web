// roleGuard.js

function restrictAccess(prohibitedRoles) {
    // Get the token from sessionStorage
    const token = sessionStorage.getItem('auth_token');

    if (!token) {
        window.location.href = window.loginRoute; // Use the global variable to redirect to the login page
        return;
    }

    axios.get('/api/user/get-user-role', {
        headers: {
            'Authorization': `Bearer ${token}`
        }
    })
    .then(function (response) {
        console.log('dor')
        const role = response.data.data.job_title_role;
        if (prohibitedRoles.includes(role)) {
            console.log('gak boleh wleee')
            window.location.href = window.dashboardRoute; // Use the global variable to redirect to the dashboard
        }
    })
    .catch(function (error) {
        console.error('Error fetching user role:', error);
    });
}
