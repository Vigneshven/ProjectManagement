<div class="search-filters">
    <div class="form-group">
        <label for="title-search">Search by Project title</label>
        <input type="text" id="title-search" placeholder="Enter your project title" />
    </div>
    <div class="form-group">
        <label for="description-search">Search by Project Description</label>
        <input type="text" id="description-search" placeholder="Enter your project description" />
    </div>
    <div class="form-group">
        <label for="status-search">Filter by Status</label>
        <select id="status-search">
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="in_progress">In-Progress</option>
            <option value="completed">Completed</option>
        </select>
    </div>
    <div class="form-group">
        <label for="created-date">Created At</label>
        <input type="date" id="created-date">
    </div>
    <div class="filter-actions">
        <button type="button" id="search-button">Search</button>
        <button type="button" id="reset-button">Reset</button>
    </div>
</div>