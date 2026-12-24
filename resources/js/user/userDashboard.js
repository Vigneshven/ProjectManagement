async function loadDashboard(){
    try{
        const res = await fetch('/api/user/dashboard',{
            method:"GET",
            headers:{
                'Accept':'application/json'
            },
            credentials:'same-origin',
        });

        if(!res.ok){
            throw new Error(`HTTP error: ${res.status}`);
        }

        const data = await res.json();

        document.getElementById('total-projects').textContent =
        data.summary.total_projects;

        document.getElementById('pending-projects').textContent =
        data.summary.pending_projects;

        document.getElementById('in-progress-projects').textContent =
        data.summary.in_progress_projects;

        document.getElementById('completed-projects').textContent =
        data.summary.completed_projects;
document.getElementById('spa-logout').addEventListener('click', async () => {
    try {
        const xsrfToken = decodeURIComponent(
            document.cookie
                .split('; ')
                .find(row => row.startsWith('XSRF-TOKEN='))
                ?.split('=')
                .slice(1)
                .join('=') ?? ''
        );

        const response = await fetch('/spalogout', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-XSRF-TOKEN': xsrfToken,
            },
            credentials: 'same-origin',
        });

        const data = await response.json();

        console.log(data);

        if (response.ok) {
            window.location.href = '/login';
        }
    } catch (error) {
        console.error('Logout failed:', error);
    }
});

    }catch(error){
        console.log(error)

    }
}
loadDashboard();