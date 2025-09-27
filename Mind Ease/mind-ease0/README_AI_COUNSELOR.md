# AI Counselor Setup Guide

## Overview
This guide will help you set up the Gemini 2.5 Flash AI Counselor for your MindEase mental health application.

## Features
- **Empathetic AI Counselor**: Powered by Google's Gemini 2.5 Flash model
- **Mental Health Focused**: Specialized prompts for counseling scenarios
- **Crisis Detection**: Automatically detects and responds to crisis situations
- **Personalized Responses**: Uses user information for tailored support
- **Conversation Context**: Maintains chat history for coherent conversations
- **Fallback Support**: Provides helpful responses even when API is unavailable

## Setup Instructions

### 1. Get Gemini API Key
1. Visit [Google AI Studio](https://makersuite.google.com/app/apikey)
2. Sign in with your Google account
3. Create a new API key
4. Copy the API key for the next step

### 2. Configure Environment
1. Copy `.env.example` to `.env`:
   ```bash
   cp .env.example .env
   ```
2. Open `.env` and replace `your_gemini_api_key_here` with your actual API key:
   ```
   GEMINI_API_KEY=your_actual_api_key_here
   ```

### 3. Security Setup
Add `.env` to your `.gitignore` file to prevent accidentally committing your API key:
```
.env
```

### 4. Test the Integration
1. Start your web server (XAMPP, WAMP, etc.)
2. Log in as a student
3. Click on "AI Counselor" in the chat list
4. Send a test message like "Hello, I'm feeling anxious"
5. The AI should respond with empathetic, professional counseling support

## AI Counselor Capabilities

### Crisis Management
The AI automatically detects crisis situations and provides appropriate resources:
- Suicide prevention hotlines
- Crisis text lines
- Emergency service recommendations

### Mental Health Support
Specialized responses for:
- **Anxiety**: Breathing techniques, grounding exercises
- **Depression**: Supportive messages, professional referrals
- **Stress**: Coping strategies, task management tips
- **General Support**: Active listening, validation, encouragement

### Professional Boundaries
- Clearly identifies as an AI assistant
- Encourages professional help when appropriate
- Maintains ethical counseling practices
- Provides crisis resources when needed

## Technical Details

### API Configuration
- **Model**: `gemini-2.0-flash-exp`
- **Temperature**: 0.7 (balanced creativity/consistency)
- **Max Tokens**: 1024
- **Safety Settings**: Enabled for all harmful content categories

### Database Integration
- Messages stored in existing `messages` table
- AI messages use `sender_id = 'ai'`
- Conversation history maintained for context
- User personalization based on profile data

### Fallback System
When the Gemini API is unavailable, the system provides:
- Context-aware responses based on keywords
- Crisis intervention resources
- General supportive messages
- Encouragement to seek professional help

## Troubleshooting

### Common Issues

**AI not responding:**
1. Check your API key in `.env`
2. Verify internet connection
3. Check PHP error logs for API issues

**"Only students can chat" error:**
- Ensure you're logged in as a student role
- Counselors cannot access AI chat (by design)

**API quota exceeded:**
- Check your Google Cloud billing
- Monitor API usage in Google AI Studio

### Error Logs
Check your PHP error logs for detailed error messages:
```bash
tail -f /path/to/php/error.log
```

## Customization

### Modifying AI Personality
Edit the `createSystemPrompt()` function in `php/api/ai_chat.php` to adjust:
- Counseling approach
- Response style
- Professional boundaries
- Crisis protocols

### Adding New Fallback Responses
Modify the `getFallbackResponse()` function to add responses for:
- New mental health conditions
- Specific keywords
- Custom support scenarios

## Best Practices

### For Users
- Be honest about your feelings
- Don't share highly sensitive personal information
- Remember this is AI support, not professional therapy
- Seek professional help for serious mental health concerns

### For Administrators
- Regularly monitor AI responses for quality
- Update fallback responses based on user feedback
- Keep API keys secure and rotate them periodically
- Monitor API usage and costs

## Support
If you encounter issues with the AI Counselor:
1. Check this documentation
2. Review PHP error logs
3. Test with fallback responses disabled
4. Contact your system administrator

---

**Important**: The AI Counselor is designed to provide supportive conversations and basic mental health resources. It is not a replacement for professional mental health care and should not be used for emergency situations.
