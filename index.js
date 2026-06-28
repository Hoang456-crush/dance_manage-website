const { GoogleGenerativeAI } = require("@google/generative-ai");

// Access your API key from environment variables
const genAI = new GoogleGenerativeAI("AQ.Ab8RN6L1doQU1ZWkHYcmfciujLxBUxGdk-iTBGe3hI_gavuG9A");

async function run() {
  const model = genAI.getGenerativeModel({ model: "gemini-1.5-flash" });
  const result = await model.generateContent("Hello, how are you?");
  console.log(result.response.text());
}

run();