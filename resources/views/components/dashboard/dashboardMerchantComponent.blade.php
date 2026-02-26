<header class="top-header">
    <h1>Dashboard</h1>
    <div class="header-tools">
        <div class="search-bar">
            <i class="ri-search-line"></i>
            <input type="text" placeholder="Search">
        </div>
    </div>
</header>

<section class="content-grid">
    <div class="left-col">
        <div class="section-header">
            <h2>My Classes</h2>
            <a href="#">View All</a>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Course Code</th>
                        <th>Course Name</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>COSC 65</td>
                        <td>Architecture and Organization</td>
                    </tr>
                    <tr>
                        <td>COSC 101</td>
                        <td>Computer Graphics and Design</td>
                    </tr>
                    <tr>
                        <td>COSC 95</td>
                        <td>Programming Languages</td>
                    </tr>
                    <tr>
                        <td>MATH 04</td>
                        <td>Experimental Statistics</td>
                    </tr>
                    <tr>
                        <td>DCIT 60</td>
                        <td>Methods of Research</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="section-header" style="margin-top: 30px;">
            <h2>Timetable</h2>
            <a href="#">View All</a>
        </div>
        <div class="timetable-list">
            <p class="date-label">Today 21:06</p>
            <div class="timetable-card">
                <div class="time-info">3:30 PM</div>
                <div class="class-info">
                    <div class="icon-box"><i class="ri-book-read-line"></i></div>
                    <div>
                        <p class="class-title">Architecture and Organization</p>
                        <p class="class-meta">Lecturer: John Doe • Google Meet</p>
                    </div>
                </div>
                <div class="lesson-tag">Lesson 8<br><span>60 mins</span></div>
            </div>
        </div>
    </div>

    <div class="right-col">
        <div class="profile-card">
            <div class="profile-header">
                <h3>Profile</h3>
                <i class="ri-pencil-line"></i>
            </div>
            <div class="profile-info">
                <img src="https://ui-avatars.com/api/?name=Angel+Fojardo&background=8A70D6&color=fff" alt="Avatar">
                <h4>Angel Fojardo</h4>
                <p>4th year BSCS</p>
            </div>
        </div>

        

        <div class="task-progress">
            <div class="section-header">
                <h2>Task Progress</h2>
                <a href="#">View All</a>
            </div>
            <div class="progress-item">
                <div class="circle-progress" style="--perc: 50%;">50%</div>
                <div class="progress-text">
                    <p>Programming Languages</p>
                    <span>2 tasks</span>
                </div>
                <i class="ri-arrow-right-s-line"></i>
            </div>
            <div class="progress-item">
                <div class="circle-progress" style="--perc: 80%;">80%</div>
                <div class="progress-text">
                    <p>Experimental Statistics</p>
                    <span>3 tasks</span>
                </div>
                <i class="ri-arrow-right-s-line"></i>
            </div>
        </div>
    </div>
</section>
