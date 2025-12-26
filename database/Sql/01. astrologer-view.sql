DROP VIEW IF EXISTS astrovigya.astrologerView;

    CREATE VIEW astrovigya.astrologerView AS SELECT

      user.id user_id,
      user.language,
      user.role,
      user.mobile,
      user.email,
      user.password,
      user.full_name,
      user.display_name,
      user.gender,
      user.dob,
      user.profile_pic,
      user.status,
      user.firebase_token,
      user.device_id,
      user.token,
      user.open_app,
      user.blocked_by_admin,
      user.remember_token,

      astrologer.user_id astrologer_details_user_id,
      astrologer.astrologer_id,
      astrologer.year_of_experience,
      astrologer.language astro_language,
      astrologer.specialization,
      astrologer.short_bio,
      astrologer.goverment_id,
      astrologer.goverment_id_proof_pic,
      astrologer.address_proof_id,
      astrologer.address_proof_pic,
      astrologer.facebook_link,
      astrologer.instragram_link,
      astrologer.linkedin_link,
      astrologer.youtube_link,
      astrologer.call_consultancy,
      astrologer.chat_consultancy,
      astrologer.session_for_free,
      astrologer.plateform_fees,
      astrologer.set_availability,
      astrologer.show_status,
      astrologer.rating,
      astrologer.puja_rating,
      astrologer.session_status,
      astrologer.active_status,

      yoe.expriences_years AS year_of_experience_name,

      gp.govt_proof_name,

      ap.address_proof_name,

      astro_serv.consultation,
      astro_serv.rate_price


      FROM  astrovigya.astrologer_details  AS astrologer
      LEFT OUTER JOIN astrovigya.users  AS user ON astrologer.user_id = user.id
      LEFT OUTER JOIN astrovigya.year_of_expriences  AS yoe ON astrologer.year_of_experience = yoe.id
      LEFT OUTER JOIN astrovigya.goverment_proofs  AS gp ON astrologer.goverment_id = gp.id
      LEFT OUTER JOIN astrovigya.address_proofs  AS ap ON astrologer.address_proof_id = ap.id
      LEFT OUTER JOIN astrovigya.astrologer_services  AS astro_serv ON astrologer.user_id = astro_serv.user_id AND astro_serv.remedies_service='0'