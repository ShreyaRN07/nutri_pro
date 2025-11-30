const questions = [
    {
        question: "What vitamin is primarily obtained from sunlight?",
        options: ["Vitamin A", "Vitamin B12", "Vitamin C", "Vitamin D"],
        answer: "Vitamin D"
    },
    {
        question: "Which nutrient is most essential for building and repairing tissues?",
        options: ["Carbohydrates", "Proteins", "Fats", "Vitamins"],
        answer: "Proteins"
    },
    {
        question: "What is the main source of energy for the body?",
        options: ["Vitamins", "Minerals", "Fats", "Carbohydrates"],
        answer: "Carbohydrates"
    },
    {
        question: "Which mineral is important for bone health?",
        options: ["Iron", "Calcium", "Sodium", "Potassium"],
        answer: "Calcium"
    },
    {
        question: "What is the recommended daily water intake for adults?",
        options: ["1 liter", "2 liters", "3 liters", "4 liters"],
        answer: "2 liters"
    },
    {
        question: "Which fruit is highest in Vitamin C?",
        options: ["Apple", "Banana", "Orange", "Kiwi"],
        answer: "Kiwi"
    },
    {
        question: "What type of fat is considered unhealthy?",
        options: ["Saturated fat", "Monounsaturated fat", "Polyunsaturated fat", "Trans fat"],
        answer: "Trans fat"
    },
    {
        question: "What is the primary function of fiber in the diet?",
        options: ["Energy source", "Build muscle", "Digestive health", "Immune support"],
        answer: "Digestive health"
    },
    {
        question: "Which of the following is a complete protein?",
        options: ["Rice", "Peas", "Eggs", "Bread"],
        answer: "Eggs"
    },
    {
        question: "Which vitamin is important for vision?",
        options: ["Vitamin A", "Vitamin B", "Vitamin D", "Vitamin E"],
        answer: "Vitamin A"
    },
    {
        question: "What is the main component of human bones?",
        options: ["Water", "Calcium", "Phosphorus", "Sodium"],
        answer: "Calcium"
    },
    {
        question: "Which food is a good source of Omega-3 fatty acids?",
        options: ["Chicken", "Beef", "Salmon", "Pork"],
        answer: "Salmon"
    },
    {
        question: "What is the term for the amount of energy provided by food?",
        options: ["Calories", "Fats", "Proteins", "Carbohydrates"],
        answer: "Calories"
    },
    {
        question: "What is a good source of dietary fiber?",
        options: ["White bread", "Fruits", "Candy", "Soda"],
        answer: "Fruits"
    },
    {
        question: "Which nutrient helps in the absorption of fat-soluble vitamins?",
        options: ["Water", "Fiber", "Fat", "Protein"],
        answer: "Fat"
    },
    {
        question: "What is the recommended serving size of nuts?",
        options: ["1 ounce", "2 ounces", "1 cup", "1 tablespoon"],
        answer: "1 ounce"
    },
    {
        question: "Which mineral is essential for oxygen transport in the blood?",
        options: ["Calcium", "Iron", "Zinc", "Magnesium"],
        answer: "Iron"
    },
    {
        question: "What is the main benefit of antioxidants?",
        options: ["Boost energy", "Fight inflammation", "Promote digestion", "Strengthen bones"],
        answer: "Fight inflammation"
    },
    {
        question: "What does BMI stand for?",
        options: ["Body Mass Index", "Body Muscle Indicator", "Body Metabolism Index", "Body Measurement Indicator"],
        answer: "Body Mass Index"
    },
    {
        question: "Which food group should be the largest portion of your diet?",
        options: ["Fruits and vegetables", "Grains", "Protein", "Dairy"],
        answer: "Grains"
    },
    {
        question: "What is a common symptom of dehydration?",
        options: ["Increased appetite", "Dry mouth", "Fatigue", "Both B and C"],
        answer: "Both B and C"
    },
];

let currentQuestionIndex = 0;
let score = 0;

function shuffleArray(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1
