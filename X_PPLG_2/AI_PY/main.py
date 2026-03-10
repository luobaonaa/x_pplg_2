from google.generativeai as genai

# ambil model
model = genai.GenerativeModel("gemini-3-flash-preview")

# menggunakan key api sendiri
genai.configure(api_key="AIzaSyDYgsybfRj5x5ruNBF3_ORxLBKlNDRbZSM")

# pertanyaan
ask = input("tanya woi!! ")

# mengolah isi dari pertanyaan

response = model.generate_content(ask)

# output
print(response.text)