import { Injectable } from "@angular/core";
import { Router } from "@angular/router";
import { CommonService } from "./CommonService";

@Injectable({
  providedIn: 'root'
})

export class AuthService {

  constructor(private httpService: CommonService, private router: Router) { }

}