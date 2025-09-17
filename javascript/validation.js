const validation = new JustValidate("#psignup")

validation
    .addField("#name"), [
        {
            rule: "required"
        }
    ]