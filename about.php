<?php
$pageTitle = 'About Us';
require_once 'includes/header.php';
?>

<section class="about">
    <div class="container">
        <h1>About BookBlitz Books</h1>
        <div class="about-content">
            <img src="aboutus.jpg" alt="About Us">
            <div class="about-text">
                <h2>Our Story</h2>
                <p>Welcome to BookBlitz, your one-stop online bookstore! We are passionate about books and believe in the power of storytelling to inspire, educate, and entertain. Our mission is to connect readers with their next favorite book while providing a seamless and enjoyable shopping experience.</p>
                <p>Founded in 2010, BookBlitz has grown from a small passion project to a thriving online community of book lovers. We offer a wide range of genres, from fiction and non-fiction to classics and bestsellers, ensuring there's something for everyone.</p>
            </div>
        </div>

        <!-- Team Section -->
        <div class="team">
            <h2>Meet Our Team</h2>
            <div class="team-members">
                <div class="team-member">
                    <img src="au1.jpg" alt="Team Member">
                    <h3>U.S.N. Ninduwara</h3>
                    <p>Founder & CEO</p>
                </div>
                <div class="team-member">
                    <img src="au2.jpg" alt="Team Member">
                    <h3>D.U. Galahitiyawa</h3>
                    <p>Head of Operations</p>
                </div>
                <div class="team-member">
                    <img src="au3.jpg" alt="Team Member">
                    <h3>W.D.M.S. Abeywardena</h3>
                    <p>Marketing Manager</p>
                </div>
            </div>
        </div>

        <!-- Mission Section -->
        <div class="mission">
            <h2>Our Mission</h2>
            <p>At BookBlitz, our mission is to make reading accessible and enjoyable for everyone. We strive to create a community of book lovers who can discover, share, and celebrate their favorite stories.</p>
        </div>
    </div>
</section>

<style>
.about {
    padding: 60px 0;
}

.about h1 {
    text-align: center;
    font-size: 3rem;
    color: var(--primary-color);
    margin-bottom: 40px;
}

.about-content {
    display: flex;
    align-items: center;
    gap: 40px;
    margin-bottom: 60px;
}

.about-content img {
    max-width: 50%;
    height: auto;
    border-radius: 8px;
}

.about-text h2 {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 20px;
}

.about-text p {
    font-size: 1.1rem;
    line-height: 1.8;
    margin-bottom: 20px;
}

.team {
    margin-bottom: 60px;
}

.team h2 {
    text-align: center;
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 40px;
}

.team-members {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.team-member {
    text-align: center;
    background: var(--white);
    padding: 30px;
    border-radius: 8px;
    box-shadow: var(--shadow);
    transition: transform 0.3s ease;
}

.team-member:hover {
    transform: translateY(-10px);
}

.team-member img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 20px;
}

.team-member h3 {
    font-size: 1.3rem;
    color: var(--primary-color);
    margin-bottom: 10px;
}

.team-member p {
    color: var(--secondary-color);
    font-weight: bold;
}

.mission {
    text-align: center;
    background: var(--light-bg);
    padding: 40px;
    border-radius: 8px;
}

.mission h2 {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 20px;
}

.mission p {
    font-size: 1.2rem;
    line-height: 1.8;
    max-width: 800px;
    margin: 0 auto;
}

@media (max-width: 768px) {
    .about-content {
        flex-direction: column;
        text-align: center;
    }
    
    .about-content img {
        max-width: 100%;
    }
    
    .about h1 {
        font-size: 2.5rem;
    }
    
    .team h2,
    .mission h2 {
        font-size: 2rem;
    }
    
    .team-members {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
