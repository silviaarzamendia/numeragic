<?php
$page_title = "🚀 FREE Business and Startup Name Numerology Calculator | Find Your Lucky Company Name";
$page_description = "Discover your business numerological energy with our free calculator. Get complete analysis + recommended brand colors for your company. Find the perfect startup name.";
$page_keywords = "business numerology, startup numerology, company name numerology, numerology calculator, business numbers, brand energy, commercial numerology, startup name numerology, entrepreneur numerology, business success numbers";
$current_page = "business";

include 'includes/header.php';
?>

<header class="header">
    <h1>✨ Business and Startups Numerology ✨</h1>
    <p>Discover the numerological energy of your brand and its success potential</p>
</header>

<main class="card">
    <section class="input-section">
        <h2>Calculate Your Company's Numerology</h2>
        <div class="input-group">
            <label for="companyName">Your Company or Brand Name:</label>
            <input type="text" id="companyName" placeholder="e.g. Apple, Microsoft, Tesla..." maxlength="50" aria-describedby="company-help">
            <small id="company-help" style="color: #666; font-size: 0.9em; margin-top: 5px; display: block;">
                Enter your company's full name as it appears officially
            </small>
        </div>
        <button class="btn" onclick="calculateNumerology()" type="button" aria-label="Calculate business name numerology">
            Calculate Numerology
        </button>
    </section>

    <section id="result" class="result" aria-live="polite">
        <h2>Result for: <span id="resultName"></span></h2>
        <div class="number-display" id="numerologyNumber" role="img" aria-label="Numerological number"></div>
        <div class="meaning" id="meaningContent">
            <!-- Content will be generated dynamically -->
        </div>
    </section>
</main>

<aside class="card info-section">
    <h3>Why is numerology important in business?</h3>
    <p>Business numerology has been used by successful entrepreneurs for decades to make strategic decisions about commercial names, launch dates, and brand strategies.</p>
    
    <h4>Benefits of knowing your company's numerology:</h4>
    <ul>
        <li><strong>Brand energy:</strong> Each number vibrates with specific energy that can influence your company's success and recognition</li>
        <li><strong>Customer attraction:</strong> Numbers can resonate with different types of audiences and target markets</li>
        <li><strong>Strategic decisions:</strong> Many successful entrepreneurs consider numerology for timing and strategy</li>
        <li><strong>Competitive differentiation:</strong> A name with good numerological energy can stand out in saturated markets</li>
        <li><strong>Founder confidence:</strong> Believing in your brand's positive energy generates more confidence and determination</li>
        <li><strong>Energetic coherence:</strong> Aligning name, mission, and values with numerology for greater impact</li>
    </ul>
    
    <h4>Examples of famous companies and their numerology:</h4>
    <p>Many successful companies have numbers that match their industry and business focus. Numerology can explain why certain names resonate so strongly with the public.</p>
</aside>

<?php include 'includes/footer.php'; ?>

<script src="js/numerology.js"></script>
</body>
</html>