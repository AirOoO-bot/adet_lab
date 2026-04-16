import requests
import json

# Make sure this matches your folder name in C:\xamppnew\htdocs\
BASE_URL = "http://localhost:8000/api.php"


def handle_response(response):
    print("\n" + "=" * 40)
    try:
        # Attempts to parse the JSON response from your api.php
        data = response.json()

        # Check if the response is a list (returned by get_notes)
        if isinstance(data, list):
            print(f" Found {len(data)} notes:")
            print(json.dumps(data, indent=2))
        # Check for the 'error' key defined in your api.php
        elif "error" in data:
            print(f" API ERROR: {data['error']}")
        else:
            # Handles success messages for register, login, and add_note
            print(f" SUCCESS: {data.get('message')}")
            if "user_id" in data:
                print(f"User ID: {data['user_id']}")
        return data
    except Exception:
        # If api.php crashes or sends a PHP error, this prevents a Python crash
        print(" SERVER ERROR: The server did not return valid JSON.")
        print("Raw Server Output:", response.text[:500])
        return {}


def main():
    user_id = None
    while True:
        print(f"\n--- REST API CLIENT (User ID: {user_id if user_id else 'None'}) ---")
        print(
            "1. Register\n2. Login\n3. Add Note\n4. View Notes\n5. Delete Note\n6. Exit"
        )
        choice = input("Select an option: ")

        if choice == "1":
            payload = {
                "name": input("Enter Name: "),
                "email": input("Enter Email: "),
                "password": input("Enter Password: "),
            }
            handle_response(requests.post(f"{BASE_URL}?action=register", json=payload))

        elif choice == "2":
            payload = {
                "email": input("Enter Email: "),
                "password": input("Enter Password: "),
            }
            res = handle_response(
                requests.post(f"{BASE_URL}?action=login", json=payload)
            )
            if "user_id" in res:
                user_id = res["user_id"]

        elif choice == "3":
            if not user_id:
                print(" Please login first!")
                continue
            payload = {
                "user_id": user_id,
                "title": input("Note Title: "),
                "content": input("Note Content: "),
            }
            handle_response(requests.post(f"{BASE_URL}?action=add_note", json=payload))

        elif choice == "4":
            if not user_id:
                print(" Please login first!")
                continue
            # Matches your api.php GET logic for get_notes
            handle_response(
                requests.get(f"{BASE_URL}?action=get_notes&user_id={user_id}")
            )

        elif choice == "5":
            if not user_id:
                print(" Please login first!")
                continue

            note_id = input("Enter the Note ID to delete: ")
            # Sending a DELETE request to the API
            res = requests.delete(f"{BASE_URL}?action=delete_note&note_id={note_id}")
            handle_response(res)

        elif choice == "6":
            print("Exiting...")
            break


if __name__ == "__main__":
    main()
